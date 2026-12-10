/**
 * FIXS Crew-Site Client Engine
 * - Service Worker registration (/crew-site/sw.js)
 * - Zero-FOUC Light / Dark / System theme sync
 * - IndexedDB Per-Item Offline Queue + Exponential Backoff Auto-Sync
 * - Live Camera Capture (anti-gallery) + Canvas Compression <= 180 KB + Watermark
 * - GPS Haversine watcher + Native <dialog> Safari light-dismiss fallback
 */
(function () {
  'use strict';

  const DB_NAME = 'fixs_crew_offline_db';
  const DB_VERSION = 1;
  const STORE_QUEUE = 'sync_queue';
  const STORE_WORKERS = 'kiosk_workers';
  const SYNC_URL = '/crew-site/api/v1/attendance/sync';

  // --- 1. Service Worker registration scoped strictly to /crew-site/ ---
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('/crew-site/sw.js', { scope: '/crew-site/' }).catch(() => {});
    });
  }

  // --- 2. Theme Toggle (Light / Dark / System) ---
  function getStoredTheme() {
    try { return localStorage.getItem('crew-color-scheme'); } catch { return null; }
  }
  function getSystemScheme() {
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }
  function applyMetaScheme(val) {
    const meta = document.querySelector('meta[name="color-scheme"]');
    if (meta) meta.content = val || 'light dark';
  }
  window.CrewTheme = {
    toggle() {
      const current = getStoredTheme() || getSystemScheme();
      const target = current === 'dark' ? 'light' : 'dark';
      const sys = getSystemScheme();
      try {
        if (target === sys) {
          localStorage.removeItem('crew-color-scheme');
          applyMetaScheme('light dark');
          this.persistServer('system');
        } else {
          localStorage.setItem('crew-color-scheme', target);
          applyMetaScheme(target);
          this.persistServer(target);
        }
      } catch {
        applyMetaScheme(target);
      }
    },
    set(mode) {
      try {
        if (mode === 'system') {
          localStorage.removeItem('crew-color-scheme');
          applyMetaScheme('light dark');
        } else {
          localStorage.setItem('crew-color-scheme', mode);
          applyMetaScheme(mode);
        }
      } catch {
        applyMetaScheme(mode === 'system' ? 'light dark' : mode);
      }
      this.persistServer(mode);
    },
    persistServer(mode) {
      const token = document.querySelector('meta[name="csrf-token"]')?.content;
      if (!token) return;
      fetch('/crew-site/theme', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
        body: JSON.stringify({ theme_mode: mode }),
      }).catch(() => {});
    },
  };
  window.addEventListener('storage', (e) => {
    if (e.key === 'crew-color-scheme') applyMetaScheme(e.newValue || 'light dark');
  });

  // --- 2b. Floating Sidebar Toggle (Single Button + Synchronized Motion) ---
  const mqDesktop = window.matchMedia('(min-width: 1024px)');
  window.CrewSidebar = {
    toggle() {
      const root = document.documentElement;
      if (mqDesktop.matches) {
        const hidden = root.classList.toggle('crew-sidebar-hidden');
        try { localStorage.setItem('crew-sidebar-hidden', hidden ? '1' : '0'); } catch {}
      } else {
        root.classList.toggle('crew-sidebar-open');
      }
      this.syncAria();
    },
    closeMobile() {
      const root = document.documentElement;
      if (!mqDesktop.matches && root.classList.contains('crew-sidebar-open')) {
        root.classList.remove('crew-sidebar-open');
        this.syncAria();
        document.getElementById('crew-sidebar-toggle')?.focus({ preventScroll: true });
      }
    },
    syncAria() {
      const root = document.documentElement;
      const expanded = mqDesktop.matches
        ? !root.classList.contains('crew-sidebar-hidden')
        : root.classList.contains('crew-sidebar-open');
      const btn = document.getElementById('crew-sidebar-toggle');
      if (btn) {
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        const label = expanded ? 'Sembunyikan Sidebar (Ctrl+B)' : 'Tampilkan Sidebar (Ctrl+B)';
        btn.setAttribute('title', label);
        btn.setAttribute('aria-label', label);
      }
    },
  };

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') window.CrewSidebar.closeMobile();
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
      const tag = (e.target?.tagName || '').toLowerCase();
      if (tag !== 'input' && tag !== 'textarea' && tag !== 'select') {
        e.preventDefault();
        window.CrewSidebar.toggle();
      }
    }
  });
  document.addEventListener('DOMContentLoaded', () => {
    window.CrewSidebar.syncAria();
    requestAnimationFrame(() => requestAnimationFrame(() => {
      document.documentElement.classList.add('crew-anim-ready');
    }));
  });
  mqDesktop.addEventListener('change', () => window.CrewSidebar.syncAria());

  // --- 3. Native <dialog> light-dismiss fallback for browsers without closedBy ---
  function initDialogFallback() {
    if ('closedBy' in HTMLDialogElement.prototype) return;
    const isOutside = (e, dialog) => {
      const r = dialog.getBoundingClientRect();
      return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
    };
    document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
      let pressedOutside = false;
      dialog.addEventListener('pointerdown', (e) => { pressedOutside = isOutside(e, dialog); });
      dialog.addEventListener('pointerup', (e) => { if (pressedOutside && isOutside(e, dialog)) dialog.close(); });
    });
  }
  document.addEventListener('DOMContentLoaded', initDialogFallback);

  // Photo lightbox helper
  window.CrewPhoto = {
    open(url, caption) {
      const dlg = document.getElementById('crew-photo-dialog');
      if (!dlg) return;
      const img = dlg.querySelector('img');
      const cap = dlg.querySelector('[data-caption]');
      if (img) img.src = url;
      if (cap) cap.textContent = caption || '';
      dlg.showModal();
    },
  };

  // --- 4. IndexedDB Per-Item Offline Queue ---
  function openDb() {
    return new Promise((resolve, reject) => {
      const req = indexedDB.open(DB_NAME, DB_VERSION);
      req.onupgradeneeded = () => {
        const db = req.result;
        if (!db.objectStoreNames.contains(STORE_QUEUE)) {
          db.createObjectStore(STORE_QUEUE, { keyPath: 'client_uuid' });
        }
        if (!db.objectStoreNames.contains(STORE_WORKERS)) {
          db.createObjectStore(STORE_WORKERS, { keyPath: 'site_id' });
        }
      };
      req.onsuccess = () => resolve(req.result);
      req.onerror = () => reject(req.error);
    });
  }

  function genUuid() {
    if (crypto && typeof crypto.randomUUID === 'function') return crypto.randomUUID();
    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
      const r = (Math.random() * 16) | 0;
      return (c === 'x' ? r : (r & 0x3) | 0x8).toString(16);
    });
  }

  let syncing = false;

  const OfflineQueue = {
    async add(item) {
      const db = await openDb();
      const record = Object.assign({
        client_uuid: genUuid(),
        captured_at_device: new Date().toISOString(),
        is_offline: true,
        retries: 0,
        next_retry_at: 0,
      }, item);
      await new Promise((resolve, reject) => {
        const tx = db.transaction(STORE_QUEUE, 'readwrite');
        tx.objectStore(STORE_QUEUE).put(record);
        tx.oncomplete = resolve;
        tx.onerror = () => reject(tx.error);
      });
      await this.updateBadge();
      return record;
    },

    async all() {
      const db = await openDb();
      return new Promise((resolve, reject) => {
        const tx = db.transaction(STORE_QUEUE, 'readonly');
        const req = tx.objectStore(STORE_QUEUE).getAll();
        req.onsuccess = () => resolve(req.result || []);
        req.onerror = () => reject(req.error);
      });
    },

    async remove(uuid) {
      const db = await openDb();
      await new Promise((resolve, reject) => {
        const tx = db.transaction(STORE_QUEUE, 'readwrite');
        tx.objectStore(STORE_QUEUE).delete(uuid);
        tx.oncomplete = resolve;
        tx.onerror = () => reject(tx.error);
      });
      await this.updateBadge();
    },

    async update(item) {
      const db = await openDb();
      await new Promise((resolve, reject) => {
        const tx = db.transaction(STORE_QUEUE, 'readwrite');
        tx.objectStore(STORE_QUEUE).put(item);
        tx.oncomplete = resolve;
        tx.onerror = () => reject(tx.error);
      });
    },

    async cacheWorkers(siteId, payload) {
      try {
        const db = await openDb();
        await new Promise((resolve, reject) => {
          const tx = db.transaction(STORE_WORKERS, 'readwrite');
          tx.objectStore(STORE_WORKERS).put({ site_id: Number(siteId), payload, updated_at: Date.now() });
          tx.oncomplete = resolve;
          tx.onerror = () => reject(tx.error);
        });
      } catch {}
    },

    async getCachedWorkers(siteId) {
      try {
        const db = await openDb();
        return new Promise((resolve) => {
          const tx = db.transaction(STORE_WORKERS, 'readonly');
          const req = tx.objectStore(STORE_WORKERS).get(Number(siteId));
          req.onsuccess = () => resolve(req.result ? req.result.payload : null);
          req.onerror = () => resolve(null);
        });
      } catch { return null; }
    },

    async updateBadge() {
      const items = await this.all().catch(() => []);
      const el = document.getElementById('crew-queue-indicator');
      if (!el) return;
      if (items.length === 0) {
        el.classList.add('hidden');
        return;
      }
      el.classList.remove('hidden');
      const countEl = el.querySelector('[data-queue-count]');
      if (countEl) countEl.textContent = String(items.length);
    },

    async sendOne(payload) {
      const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
      const res = await fetch(SYNC_URL, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token,
        },
        body: JSON.stringify(payload),
      });
      const data = await res.json().catch(() => ({ ok: false, message: 'HTTP ' + res.status }));
      return { httpOk: res.ok, status: res.status, data };
    },

    async flush(force = false) {
      if (syncing || !navigator.onLine) return { synced: 0, failed: 0 };
      syncing = true;
      let synced = 0;
      let failed = 0;
      try {
        const items = await this.all();
        // Send clock_in items before clock_out items chronologically
        items.sort((a, b) => (a.captured_at_device || '').localeCompare(b.captured_at_device || ''));
        const now = Date.now();
        for (const item of items) {
          if (!force && item.next_retry_at && item.next_retry_at > now) continue;
          try {
            const { httpOk, status, data } = await this.sendOne(item);
            if (httpOk && data && data.ok) {
              await this.remove(item.client_uuid);
              synced++;
            } else if (status === 422 || status === 403) {
              // Business rejection: stop infinite retry, mark error
              item.last_error = data?.message || 'Ditolak server';
              item.retries = 99;
              item.next_retry_at = now + 3600 * 1000;
              await this.update(item);
              failed++;
            } else {
              throw new Error(data?.message || 'Retryable error');
            }
          } catch (err) {
            item.retries = (item.retries || 0) + 1;
            const backoffMs = Math.min(300000, Math.pow(2, item.retries) * 2000);
            item.next_retry_at = Date.now() + backoffMs;
            item.last_error = err.message;
            await this.update(item);
            failed++;
          }
        }
      } finally {
        syncing = false;
        await this.updateBadge();
      }
      if (synced > 0) {
        window.dispatchEvent(new CustomEvent('crew:synced', { detail: { synced, failed } }));
      }
      return { synced, failed };
    },
  };

  window.CrewQueue = OfflineQueue;

  window.addEventListener('online', () => {
    OfflineQueue.flush(true);
  });
  document.addEventListener('DOMContentLoaded', () => {
    OfflineQueue.updateBadge();
    if (navigator.onLine) {
      setTimeout(() => OfflineQueue.flush(false), 1500);
    }
    setInterval(() => {
      if (navigator.onLine) OfflineQueue.flush(false);
    }, 30000);
  });

  // --- 5. Live Camera Capture (Anti-Gallery) + <= 180 KB Compression + Watermark ---
  window.CrewCamera = {
    stream: null,
    facingMode: 'user',

    async start(videoEl, facing = 'user') {
      this.stop();
      this.facingMode = facing;
      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        throw new Error('Kamera live tidak didukung browser ini (butuh HTTPS / localhost).');
      }
      this.stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: { ideal: facing }, width: { ideal: 960 }, height: { ideal: 720 } },
        audio: false,
      });
      videoEl.srcObject = this.stream;
      await videoEl.play();
    },

    stop() {
      if (this.stream) {
        this.stream.getTracks().forEach((t) => t.stop());
        this.stream = null;
      }
    },

    captureCompressed(videoEl, watermarkLines = []) {
      const vw = videoEl.videoWidth || 640;
      const vh = videoEl.videoHeight || 480;
      const maxW = 800;
      const scale = vw > maxW ? maxW / vw : 1;
      const cw = Math.round(vw * scale);
      const ch = Math.round(vh * scale);

      const canvas = document.createElement('canvas');
      canvas.width = cw;
      canvas.height = ch;
      const ctx = canvas.getContext('2d');
      ctx.drawImage(videoEl, 0, 0, cw, ch);

      // Thin subtle watermark bar at bottom
      if (watermarkLines.length > 0) {
        const lineH = 16;
        const pad = 8;
        const barH = watermarkLines.length * lineH + pad * 2;
        ctx.fillStyle = 'rgba(9, 9, 11, 0.62)';
        ctx.fillRect(0, ch - barH, cw, barH);
        ctx.fillStyle = '#FAFAFA';
        ctx.font = '600 11px system-ui, -apple-system, sans-serif';
        watermarkLines.forEach((line, i) => {
          ctx.fillText(line, 10, ch - barH + pad + 11 + i * lineH);
        });
      }

      // Compress iteratively until <= 180 KB
      let quality = 0.78;
      let dataUrl = canvas.toDataURL('image/jpeg', quality);
      while ((dataUrl.length * 3) / 4 > 180 * 1024 && quality > 0.25) {
        quality -= 0.08;
        dataUrl = canvas.toDataURL('image/jpeg', quality);
      }

      const sizeKb = Math.round(((dataUrl.length * 3) / 4 / 1024) * 10) / 10;
      return { dataUrl, sizeKb };
    },
  };

  // --- 6. Haversine Distance Utility ---
  window.CrewGeo = {
    distanceMeters(lat1, lng1, lat2, lng2) {
      const R = 6371000;
      const toRad = (d) => (d * Math.PI) / 180;
      const dLat = toRad(lat2 - lat1);
      const dLng = toRad(lng2 - lng1);
      const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
      return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
    },
    genUuid,
  };
})();

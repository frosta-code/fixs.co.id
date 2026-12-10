/**
 * FIXS Crew-Site — Portrait ID Card True Circular Orbital Carousel
 * Features:
 * - Direct 1:1 pointer/touch drag-to-rotate with momentum & dt-normalized spring settle (60/120/144Hz smooth)
 * - True circular parametric orbital path + synchronized rotating orbital ring
 * - High-DPI (648x1028 / 300 DPI CR80) PNG individual & Batch ZIP export
 */
(function () {
  'use strict';

  function loadImage(url) {
    return new Promise((resolve) => {
      if (!url) return resolve(null);
      const img = new Image();
      img.crossOrigin = 'anonymous';
      img.onload = () => resolve(img);
      img.onerror = () => resolve(null);
      img.src = url;
    });
  }

  function roundRectPath(ctx, x, y, w, h, r) {
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.arcTo(x + w, y, x + w, y + h, r);
    ctx.arcTo(x + w, y + h, x, y + h, r);
    ctx.arcTo(x, y + h, x, y, r);
    ctx.arcTo(x, y, x + w, y, r);
    ctx.closePath();
  }

  function drawCoverImage(ctx, img, x, y, w, h) {
    const ir = img.width / img.height;
    const br = w / h;
    let sw, sh, sx, sy;
    if (ir > br) {
      sh = img.height;
      sw = sh * br;
      sx = (img.width - sw) / 2;
      sy = 0;
    } else {
      sw = img.width;
      sh = sw / br;
      sx = 0;
      sy = (img.height - sh) / 2;
    }
    ctx.drawImage(img, sx, sy, sw, sh, x, y, w, h);
  }

  function truncateText(ctx, text, maxW) {
    if (ctx.measureText(text).width <= maxW) return text;
    let t = text;
    while (t.length > 1 && ctx.measureText(t + '…').width > maxW) {
      t = t.slice(0, -1);
    }
    return t + '…';
  }

  function splitCardName(rawName) {
    const clean = String(rawName || '-').replace(/\s+/g, ' ').trim();
    if (!clean) return { primary: '-', secondary: '' };
    const paren = clean.match(/^(.+?)\s*(\([^()]+\))$/);
    if (paren) {
      return { primary: paren[1].trim(), secondary: paren[2].trim() };
    }
    const dash = clean.match(/^(.+?)\s+[-—|]\s+(.+)$/);
    if (dash) {
      return { primary: dash[1].trim(), secondary: dash[2].trim() };
    }
    return { primary: clean, secondary: '' };
  }

  function wrapWords(ctx, text, maxW) {
    const words = String(text || '').trim().split(/\s+/).filter(Boolean);
    if (words.length <= 1) return words.length ? words : ['-'];
    const lines = [];
    let current = words[0];
    for (let i = 1; i < words.length; i++) {
      const candidate = current + ' ' + words[i];
      if (ctx.measureText(candidate).width <= maxW) {
        current = candidate;
      } else {
        lines.push(current);
        current = words[i];
      }
    }
    lines.push(current);
    return lines;
  }

  function fitWrappedText(ctx, text, maxW, fontSizes, weight, maxLines) {
    for (let i = 0; i < fontSizes.length; i++) {
      const sz = fontSizes[i];
      ctx.font = `${weight} ${sz}px system-ui, -apple-system, sans-serif`;
      const lines = wrapWords(ctx, text, maxW);
      const widest = lines.reduce((m, l) => Math.max(m, ctx.measureText(l).width), 0);
      if (lines.length <= maxLines && widest <= maxW) {
        return { size: sz, lines };
      }
    }
    const fallbackSize = fontSizes[fontSizes.length - 1];
    ctx.font = `${weight} ${fallbackSize}px system-ui, -apple-system, sans-serif`;
    const lines = wrapWords(ctx, text, maxW).slice(0, maxLines);
    return { size: fallbackSize, lines };
  }

  async function renderIdCardBlob(worker, logoUrl) {
    const W = 648;
    const H = 1028;
    const canvas = document.createElement('canvas');
    canvas.width = W;
    canvas.height = H;
    const ctx = canvas.getContext('2d');

    const [logoImg, avatarImg] = await Promise.all([
      loadImage(logoUrl),
      loadImage(worker.photo_url),
    ]);

    roundRectPath(ctx, 0, 0, W, H, 38);
    ctx.save();
    ctx.clip();

    const bg = ctx.createLinearGradient(0, 0, W * 0.85, H);
    bg.addColorStop(0, '#101217');
    bg.addColorStop(0.55, '#18181B');
    bg.addColorStop(1, '#27272A');
    ctx.fillStyle = bg;
    ctx.fillRect(0, 0, W, H);

    ctx.fillStyle = 'rgba(249, 115, 22, 0.09)';
    ctx.beginPath();
    ctx.arc(W - 64, 118, 165, 0, Math.PI * 2);
    ctx.fill();

    ctx.fillStyle = 'rgba(249, 115, 22, 0.11)';
    ctx.beginPath();
    ctx.moveTo(-20, 690);
    ctx.bezierCurveTo(130, 580, 380, 790, W + 20, 635);
    ctx.lineTo(W + 20, H + 20);
    ctx.lineTo(-20, H + 20);
    ctx.closePath();
    ctx.fill();

    ctx.fillStyle = 'rgba(249, 115, 22, 0.18)';
    ctx.beginPath();
    ctx.moveTo(-20, 810);
    ctx.bezierCurveTo(180, 710, 420, 915, W + 20, 770);
    ctx.lineTo(W + 20, H + 20);
    ctx.lineTo(-20, H + 20);
    ctx.closePath();
    ctx.fill();

    roundRectPath(ctx, (W - 126) / 2, 34, 126, 22, 11);
    ctx.fillStyle = '#09090B';
    ctx.fill();
    ctx.strokeStyle = 'rgba(255,255,255,0.16)';
    ctx.lineWidth = 2;
    ctx.stroke();

    if (logoImg) {
      const lh = 44;
      const lw = (logoImg.width / logoImg.height) * lh;
      ctx.drawImage(logoImg, 44, 92, Math.min(lw, 310), lh);
    } else {
      ctx.fillStyle = '#FAFAFA';
      ctx.font = '800 30px system-ui, -apple-system, sans-serif';
      ctx.fillText('FIXS FROSTA', 44, 124);
    }

    ctx.fillStyle = '#FB923C';
    ctx.font = '700 20px system-ui, -apple-system, sans-serif';
    ctx.textAlign = 'right';
    ctx.fillText((worker.role || 'WORKER').toUpperCase(), W - 44, 121);
    ctx.textAlign = 'left';

    const avW = 264;
    const avH = 310;
    const avX = (W - avW) / 2;
    const avY = 172;
    const ringGrad = ctx.createLinearGradient(avX, avY, avX + avW, avY + avH);
    ringGrad.addColorStop(0, '#F97316');
    ringGrad.addColorStop(1, '#3F3F46');
    roundRectPath(ctx, avX - 6, avY - 6, avW + 12, avH + 12, 34);
    ctx.fillStyle = ringGrad;
    ctx.fill();

    ctx.save();
    roundRectPath(ctx, avX, avY, avW, avH, 28);
    ctx.clip();
    if (avatarImg) {
      drawCoverImage(ctx, avatarImg, avX, avY, avW, avH);
    } else {
      ctx.fillStyle = '#27272A';
      ctx.fillRect(avX, avY, avW, avH);
      ctx.fillStyle = '#FAFAFA';
      ctx.font = '800 90px system-ui, -apple-system, sans-serif';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';
      ctx.fillText((worker.initials || 'FK').toUpperCase(), W / 2, avY + avH / 2 + 4);
      ctx.textBaseline = 'alphabetic';
    }
    ctx.restore();

    // Name (explicit line break after full name + word-boundary wrap only), Job, NIP
    const maxTextW = W - 84;
    const splitName = splitCardName(worker.name || '-');
    const primaryFit = fitWrappedText(ctx, splitName.primary, maxTextW, [36, 32, 28], '800', 2);
    const primaryLH = Math.round(primaryFit.size * 1.18);
    const secondaryFit = splitName.secondary
      ? fitWrappedText(ctx, splitName.secondary, maxTextW, [25, 22, 20], '600', 2)
      : null;
    const secondaryLH = secondaryFit ? Math.round(secondaryFit.size * 1.2) : 0;

    const jobLH = 28;
    const pillH = 52;
    const gapSec = secondaryFit ? 6 : 0;
    const gapJob = 14;
    const gapPill = 20;

    const totalInfoH =
      primaryFit.lines.length * primaryLH +
      (secondaryFit ? gapSec + secondaryFit.lines.length * secondaryLH : 0) +
      gapJob + jobLH +
      gapPill + pillH;

    // Vertically center info block cleanly between avatar bottom (488) and divider (756)
    const bandTop = 496;
    const bandBottom = 748;
    let curY = bandTop + Math.max(0, (bandBottom - bandTop - totalInfoH) / 2);

    ctx.textAlign = 'center';
    ctx.fillStyle = '#FAFAFA';
    ctx.font = `800 ${primaryFit.size}px system-ui, -apple-system, sans-serif`;
    for (const line of primaryFit.lines) {
      curY += primaryLH;
      ctx.fillText(line, W / 2, curY - Math.round(primaryLH * 0.16));
    }

    if (secondaryFit) {
      curY += gapSec;
      ctx.fillStyle = '#D4D4D8';
      ctx.font = `600 ${secondaryFit.size}px system-ui, -apple-system, sans-serif`;
      for (const line of secondaryFit.lines) {
        curY += secondaryLH;
        ctx.fillText(line, W / 2, curY - Math.round(secondaryLH * 0.16));
      }
    }

    curY += gapJob + jobLH;
    ctx.fillStyle = '#A1A1AA';
    ctx.font = '500 23px system-ui, -apple-system, sans-serif';
    ctx.fillText(truncateText(ctx, worker.job_title || worker.role || '-', maxTextW), W / 2, curY - 4);

    const nipText = worker.employee_number || '-';
    ctx.font = '700 27px ui-monospace, SFMono-Regular, Menlo, monospace';
    const pillW = Math.max(210, ctx.measureText(nipText).width + 64);
    const pillX = (W - pillW) / 2;
    const pillY = Math.round(curY + gapPill);
    roundRectPath(ctx, pillX, pillY, pillW, pillH, 14);
    ctx.fillStyle = 'rgba(249, 115, 22, 0.16)';
    ctx.fill();
    ctx.strokeStyle = 'rgba(249, 115, 22, 0.52)';
    ctx.lineWidth = 2;
    ctx.stroke();

    ctx.fillStyle = '#FDBA74';
    ctx.fillText(nipText, W / 2, pillY + 35);

    ctx.strokeStyle = 'rgba(255, 255, 255, 0.12)';
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.moveTo(44, 756);
    ctx.lineTo(W - 44, 756);
    ctx.stroke();

    ctx.textAlign = 'left';
    ctx.fillStyle = '#71717A';
    ctx.font = '700 17px system-ui, -apple-system, sans-serif';
    ctx.fillText('SITE PROYEK', 44, 796);
    ctx.fillStyle = '#F4F4F5';
    ctx.font = '600 22px system-ui, -apple-system, sans-serif';
    ctx.fillText(truncateText(ctx, worker.site_label || 'HQ · Pusat', 280), 44, 830);

    ctx.textAlign = 'right';
    ctx.fillStyle = '#71717A';
    ctx.font = '700 17px system-ui, -apple-system, sans-serif';
    ctx.fillText('REGU / TIPE', W - 44, 796);
    ctx.fillStyle = '#F4F4F5';
    ctx.font = '600 22px system-ui, -apple-system, sans-serif';
    ctx.fillText(truncateText(ctx, worker.team_label || '-', 250), W - 44, 830);

    const barY = 876;
    const barH = 44;
    let bx = 64;
    const seedStr = nipText + (worker.name || '');
    ctx.fillStyle = 'rgba(250, 250, 250, 0.72)';
    for (let i = 0; bx < W - 64; i++) {
      const code = seedStr.charCodeAt(i % seedStr.length);
      const bw = ((code + i) % 3) * 2 + 2;
      const gap = ((code >> 2) % 3) * 2 + 3;
      if (bx + bw < W - 64) ctx.fillRect(bx, barY, bw, barH);
      bx += bw + gap;
    }

    ctx.textAlign = 'left';
    ctx.fillStyle = '#A1A1AA';
    ctx.font = '700 17px system-ui, -apple-system, sans-serif';
    ctx.fillText('PT FROSTA INTI KREASI', 44, 978);
    ctx.textAlign = 'right';
    ctx.fillStyle = '#FB923C';
    ctx.fillText('fixs.co.id', W - 44, 978);

    ctx.restore();

    roundRectPath(ctx, 1, 1, W - 2, H - 2, 38);
    ctx.strokeStyle = 'rgba(255,255,255,0.14)';
    ctx.lineWidth = 2;
    ctx.stroke();

    return new Promise((resolve) => canvas.toBlob((blob) => resolve(blob), 'image/png'));
  }

  // Dependency-free ZIP (STORE) packager for Batch PNG Download
  const crcTable = new Uint32Array(256);
  for (let n = 0; n < 256; n++) {
    let c = n;
    for (let k = 0; k < 8; k++) c = (c & 1) ? (0xedb88320 ^ (c >>> 1)) : (c >>> 1);
    crcTable[n] = c >>> 0;
  }
  function crc32(bytes) {
    let c = 0xffffffff;
    for (let i = 0; i < bytes.length; i++) c = crcTable[(c ^ bytes[i]) & 0xff] ^ (c >>> 8);
    return (c ^ 0xffffffff) >>> 0;
  }

  function buildZipBlob(files) {
    const encoder = new TextEncoder();
    const localParts = [];
    const centralParts = [];
    let offset = 0;

    for (const f of files) {
      const nameBytes = encoder.encode(f.name);
      const data = f.bytes;
      const crc = crc32(data);

      const lh = new ArrayBuffer(30 + nameBytes.length);
      const lv = new DataView(lh);
      lv.setUint32(0, 0x04034b50, true);
      lv.setUint16(4, 20, true);
      lv.setUint16(6, 0, true);
      lv.setUint16(8, 0, true);
      lv.setUint16(10, 0, true);
      lv.setUint16(12, 0, true);
      lv.setUint32(14, crc, true);
      lv.setUint32(18, data.length, true);
      lv.setUint32(22, data.length, true);
      lv.setUint16(26, nameBytes.length, true);
      lv.setUint16(28, 0, true);
      new Uint8Array(lh, 30).set(nameBytes);

      localParts.push(new Uint8Array(lh), data);

      const ch = new ArrayBuffer(46 + nameBytes.length);
      const cv = new DataView(ch);
      cv.setUint32(0, 0x02014b50, true);
      cv.setUint16(4, 20, true);
      cv.setUint16(6, 20, true);
      cv.setUint16(8, 0, true);
      cv.setUint16(10, 0, true);
      cv.setUint16(12, 0, true);
      cv.setUint16(14, 0, true);
      cv.setUint32(16, crc, true);
      cv.setUint32(20, data.length, true);
      cv.setUint32(24, data.length, true);
      cv.setUint16(28, nameBytes.length, true);
      cv.setUint16(30, 0, true);
      cv.setUint16(32, 0, true);
      cv.setUint16(34, 0, true);
      cv.setUint16(36, 0, true);
      cv.setUint32(38, 0, true);
      cv.setUint32(42, offset, true);
      new Uint8Array(ch, 46).set(nameBytes);
      centralParts.push(new Uint8Array(ch));

      offset += lh.byteLength + data.length;
    }

    const centralSize = centralParts.reduce((s, p) => s + p.byteLength, 0);
    const eocd = new ArrayBuffer(22);
    const ev = new DataView(eocd);
    ev.setUint32(0, 0x06054b50, true);
    ev.setUint16(4, 0, true);
    ev.setUint16(6, 0, true);
    ev.setUint16(8, files.length, true);
    ev.setUint16(10, files.length, true);
    ev.setUint32(12, centralSize, true);
    ev.setUint32(16, offset, true);
    ev.setUint16(20, 0, true);

    return new Blob([...localParts, ...centralParts, new Uint8Array(eocd)], { type: 'application/zip' });
  }

  function triggerDownload(blob, filename) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    setTimeout(() => URL.revokeObjectURL(url), 1500);
  }

  function safeFile(str) {
    return (str || 'worker').replace(/[^a-zA-Z0-9_-]+/g, '_').replace(/^_+|_+$/g, '');
  }

  // --- Silky Physics-Driven Circular Orbital Deck ---
  window.CrewIdCardDeck = {
    workers: [],
    logoUrl: '',
    index: 0,
    currentPos: 0,
    targetPos: 0,
    velocity: 0,
    rafId: null,
    lastFrameMs: 0,
    cards: [],
    ringEl: null,
    stageEl: null,
    isDragging: false,
    dragMoved: false,

    init(workers, logoUrl) {
      this.workers = workers || [];
      this.logoUrl = logoUrl || '';
      this.index = 0;
      this.currentPos = 0;
      this.targetPos = 0;
      this.velocity = 0;
      this.cards = Array.from(document.querySelectorAll('.orbital-card'));
      this.ringEl = document.querySelector('.orbital-ring');
      this.stageEl = document.getElementById('idcard-stage');

      // Click card to orbit it into center (ignored if user just dragged)
      this.cards.forEach((el) => {
        el.addEventListener('click', () => {
          if (this.dragMoved) return;
          const i = Number(el.dataset.idx);
          if (i !== this.index) this.goTo(i);
        });
      });

      this.bindDrag();
      this.updateMeta();
      this.paintOrbit(0);

      document.getElementById('idcard-prev')?.addEventListener('click', () => this.step(-1));
      document.getElementById('idcard-next')?.addEventListener('click', () => this.step(1));
      window.addEventListener('resize', () => this.paintOrbit(this.currentPos));

      // Smooth mouse wheel rotation
      let wheelAcc = 0;
      let wheelSnapTimer = null;
      this.stageEl?.addEventListener('wheel', (e) => {
        if (this.workers.length <= 1) return;
        e.preventDefault();
        const deltaSlots = Math.max(-0.45, Math.min(0.45, e.deltaY / 260));
        this.targetPos += deltaSlots;
        this.startLoop();
        clearTimeout(wheelSnapTimer);
        wheelSnapTimer = setTimeout(() => {
          this.snapToNearest();
        }, 120);
        wheelAcc += deltaSlots;
      }, { passive: false });

      document.addEventListener('keydown', (e) => {
        if (!this.stageEl) return;
        const tag = (e.target?.tagName || '').toLowerCase();
        if (tag === 'input' || tag === 'select' || tag === 'textarea') return;
        if (e.key === 'ArrowUp') { e.preventDefault(); this.step(-1); }
        if (e.key === 'ArrowDown') { e.preventDefault(); this.step(1); }
      });
    },

    bindDrag() {
      const stage = this.stageEl;
      if (!stage || this.workers.length <= 1) return;

      let startY = 0;
      let startX = 0;
      let startPos = 0;
      let lastY = 0;
      let lastTime = 0;
      let dragVel = 0;
      let pointerId = null;

      const onDown = (e) => {
        // Ignore clicks on buttons inside stage (e.g. prev/next arrows)
        if (e.target.closest('button, a')) return;
        if (e.button !== undefined && e.button !== 0) return;

        pointerId = e.pointerId;
        this.isDragging = true;
        this.dragMoved = false;
        this.velocity = 0;
        startY = lastY = e.clientY;
        startX = e.clientX;
        startPos = this.currentPos;
        lastTime = performance.now();
        dragVel = 0;

        stage.classList.add('is-dragging');
        try { stage.setPointerCapture(pointerId); } catch {}
      };

      const onMove = (e) => {
        if (!this.isDragging || e.pointerId !== pointerId) return;
        const dy = e.clientY - startY;
        const dx = e.clientX - startX;
        if (Math.hypot(dx, dy) > 6) {
          this.dragMoved = true;
        }

        // Pixels per 1 orbital slot
        const pxPerSlot = window.innerWidth < 768 ? 150 : 185;
        const newPos = startPos - dy / pxPerSlot;

        const now = performance.now();
        const dt = Math.max(4, now - lastTime) / 1000;
        const stepVel = -(e.clientY - lastY) / pxPerSlot / dt;
        // Exponentially smooth velocity for silky momentum throw
        dragVel = dragVel * 0.55 + stepVel * 0.45;
        lastY = e.clientY;
        lastTime = now;

        this.currentPos = newPos;
        this.targetPos = newPos;
        this.syncIndexFromPos(newPos);
        this.paintOrbit(newPos);
      };

      const onUp = (e) => {
        if (!this.isDragging || e.pointerId !== pointerId) return;
        this.isDragging = false;
        stage.classList.remove('is-dragging');
        try { stage.releasePointerCapture(pointerId); } catch {}

        // Apply momentum throw & snap cleanly to nearest orbital slot
        const clampedVel = Math.max(-10, Math.min(10, dragVel));
        const projected = this.currentPos + clampedVel * 0.18;
        this.targetPos = Math.round(projected);
        this.velocity = clampedVel * 0.45;
        this.syncIndexFromPos(this.targetPos);
        this.startLoop();

        // Allow click again right after current tick
        setTimeout(() => { this.dragMoved = false; }, 30);
      };

      stage.addEventListener('pointerdown', onDown);
      stage.addEventListener('pointermove', onMove);
      stage.addEventListener('pointerup', onUp);
      stage.addEventListener('pointercancel', onUp);
    },

    syncIndexFromPos(pos) {
      const n = this.workers.length;
      if (n === 0) return;
      const rounded = Math.round(pos);
      const nextIdx = ((rounded % n) + n) % n;
      if (nextIdx !== this.index) {
        this.index = nextIdx;
        this.updateMeta();
      }
    },

    snapToNearest() {
      this.targetPos = Math.round(this.targetPos);
      this.syncIndexFromPos(this.targetPos);
      this.startLoop();
    },

    step(delta) {
      const n = this.workers.length;
      if (n <= 1) return;
      this.targetPos = Math.round(this.targetPos) + delta;
      this.syncIndexFromPos(this.targetPos);
      this.startLoop();
    },

    goTo(targetIdx) {
      const n = this.workers.length;
      if (targetIdx < 0 || targetIdx >= n) return;
      const base = Math.round(this.targetPos);
      const curMod = ((base % n) + n) % n;
      let diff = ((targetIdx - curMod) % n + n) % n;
      if (diff > n / 2) diff -= n;
      if (diff === 0) return;
      this.targetPos = base + diff;
      this.index = targetIdx;
      this.updateMeta();
      this.startLoop();
    },

    startLoop() {
      if (this.rafId) return;
      this.lastFrameMs = performance.now();

      const tick = (now) => {
        const dt = Math.min(0.05, Math.max(0.001, (now - this.lastFrameMs) / 1000));
        this.lastFrameMs = now;

        if (!this.isDragging) {
          // Second-order critically-damped spring (silky smooth on 60/120/144Hz)
          const stiffness = 135;
          const damping = 21;
          const force = (this.targetPos - this.currentPos) * stiffness;
          const accel = force - this.velocity * damping;
          this.velocity += accel * dt;
          this.currentPos += this.velocity * dt;

          this.syncIndexFromPos(this.currentPos);
          this.paintOrbit(this.currentPos);

          if (Math.abs(this.targetPos - this.currentPos) < 0.0008 && Math.abs(this.velocity) < 0.002) {
            this.currentPos = this.targetPos;
            this.velocity = 0;
            this.paintOrbit(this.currentPos);
            this.rafId = null;
            return;
          }
        }

        this.rafId = requestAnimationFrame(tick);
      };

      this.rafId = requestAnimationFrame(tick);
    },

    paintOrbit(pos) {
      const n = this.workers.length;
      if (n === 0) return;

      const isMobile = window.innerWidth < 768;
      // Circular orbit center sits to the right of the center card:
      // R = orbit radius; angle = d * 46deg
      const radiusX = isMobile ? 260 : 480;
      const radiusY = isMobile ? 210 : 255;
      const angleStepRad = (isMobile ? 46 : 48) * (Math.PI / 180);

      // Spin the orbital background ring & comet dot in lockstep
      if (this.ringEl) {
        const ringDeg = pos * -42;
        this.ringEl.style.transform = `translate3d(0, -50%, 0) rotate(${ringDeg.toFixed(2)}deg)`;
      }

      this.cards.forEach((el) => {
        const i = Number(el.dataset.idx);
        let d = ((i - pos) % n + n) % n;
        if (d > n / 2) d -= n;

        const absD = Math.abs(d);
        const angle = d * angleStepRad;

        // Parametric circular arc:
        // d = 0 -> (0, 0) upright center
        // d = -1 -> curves right & up along the circle (+x, -y) tilted +19deg
        // d = +1 -> curves right & down along the circle (+x, +y) tilted -19deg
        const x = radiusX * (1 - Math.cos(angle));
        const y = radiusY * Math.sin(angle);
        const rot = -d * (isMobile ? 16 : 20);
        const scale = Math.max(0.45, 1 - Math.min(absD, 1.75) * 0.27);

        let opacity = 0;
        if (absD < 1.55) {
          opacity = absD <= 1 ? (1 - absD * 0.40) : Math.max(0, 0.60 * (1 - (absD - 1) / 0.55));
        }

        const zIndex = Math.round(40 - absD * 12);
        const visible = opacity > 0.02;

        el.style.transform = `translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0) rotate(${rot.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
        el.style.opacity = opacity.toFixed(3);
        el.style.zIndex = String(zIndex);
        el.style.pointerEvents = visible ? 'auto' : 'none';
        el.classList.toggle('is-active-card', absD < 0.28);
      });
    },

    updateMeta() {
      const n = this.workers.length;
      if (n === 0) return;

      const counter = document.getElementById('idcard-counter');
      if (counter) counter.textContent = `${this.index + 1} / ${n}`;

      const cur = this.workers[this.index];
      const nameEl = document.getElementById('idcard-active-name');
      const metaEl = document.getElementById('idcard-active-meta');
      if (nameEl) nameEl.textContent = cur.name;
      if (metaEl) metaEl.textContent = `${cur.employee_number} · ${cur.site_label}`;

      document.querySelectorAll('.idcard-dot').forEach((d) => {
        d.classList.toggle('is-active', Number(d.dataset.idx) === this.index);
      });
    },

    async downloadCurrent(btn) {
      if (!this.workers.length) return;
      const cur = this.workers[this.index];
      if (btn) btn.disabled = true;
      try {
        const blob = await renderIdCardBlob(cur, this.logoUrl);
        triggerDownload(blob, `IDCard_${safeFile(cur.employee_number)}_${safeFile(cur.name)}.png`);
      } finally {
        if (btn) btn.disabled = false;
      }
    },

    async downloadBatchZip(btn) {
      if (!this.workers.length) return;
      const origTitle = btn?.title || '';
      if (btn) { btn.disabled = true; btn.style.opacity = '0.5'; }
      try {
        const files = [];
        for (const w of this.workers) {
          const blob = await renderIdCardBlob(w, this.logoUrl);
          const buf = await blob.arrayBuffer();
          files.push({
            name: `IDCard_${safeFile(w.employee_number)}_${safeFile(w.name)}.png`,
            bytes: new Uint8Array(buf),
          });
        }
        const zip = buildZipBlob(files);
        const dateTag = new Date().toISOString().slice(0, 10);
        triggerDownload(zip, `FIXS_Batch_IDCards_${dateTag}.zip`);
      } finally {
        if (btn) { btn.disabled = false; btn.style.opacity = ''; btn.title = origTitle; }
      }
    },
  };
})();

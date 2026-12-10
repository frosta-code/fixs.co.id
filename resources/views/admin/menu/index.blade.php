@extends('layouts.admin')

@section('title', 'Menu & Navbar Bersarang')
@section('page_title', 'Kelola Menu Navigasi & Sub-Navbar Bersarang')

@section('content')

<div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 25px;">
    <!-- Left: Existing Navigation Structure -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-sitemap" style="margin-right: 8px; color: var(--accent);"></i> Struktur Hierarki Navbar (Live)</h3>
            <span class="badge badge-primary">{{ $rootMenus->count() }} Menu Utama</span>
        </div>
        <div class="card-body">
            <p style="font-size: 13.5px; color: var(--text-muted); margin-bottom: 20px;">
                Berikut adalah susunan menu navigasi yang sedang aktif di website publik. Anda dapat melihat tingkatan menu bertingkat (parent & sub-menu).
            </p>

            <div class="menu-tree">
                @foreach($rootMenus as $root)
                    <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 6px; padding: 14px 18px; margin-bottom: 12px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-folder" style="color: var(--accent); font-size: 16px;"></i>
                                <strong style="font-size: 15px;">{{ $root->title }}</strong>
                                <span style="font-size: 12px; color: var(--text-muted); background: #e2e8f0; padding: 2px 8px; border-radius: 4px;">{{ $root->url }}</span>
                                <span style="font-size: 11px; color: #64748b;">Urutan: {{ $root->order }}</span>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button onclick="editMenu({{ json_encode($root) }})" class="btn btn-dark btn-sm" style="padding: 4px 8px;"><i class="fas fa-pen"></i></button>
                                <form action="{{ route('admin.menu.destroy', $root->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini beserta seluruh sub-menunya?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </div>

                        <!-- 1st Level Children -->
                        @if($root->children && $root->children->count() > 0)
                            <div style="margin-left: 25px; margin-top: 10px; border-left: 2px dashed #cbd5e1; padding-left: 15px;">
                                @foreach($root->children as $child)
                                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 4px; padding: 8px 12px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-level-down-alt" style="color: #64748b; font-size: 12px;"></i>
                                            <span style="font-weight: 600; font-size: 14px;">{{ $child->title }}</span>
                                            <span style="font-size: 12px; color: var(--text-muted);">{{ $child->url }}</span>
                                        </div>
                                        <div style="display: flex; gap: 6px;">
                                            <button onclick="editMenu({{ json_encode($child) }})" class="btn btn-dark btn-sm" style="padding: 3px 6px; font-size: 11px;"><i class="fas fa-pen"></i></button>
                                            <form action="{{ route('admin.menu.destroy', $child->id) }}" method="POST" onsubmit="return confirm('Hapus sub-menu ini?');" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" style="padding: 3px 6px; font-size: 11px;"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- 2nd Level Children (Nested) -->
                                    @if($child->children && $child->children->count() > 0)
                                        <div style="margin-left: 25px; margin-top: 6px; border-left: 2px dashed #94a3b8; padding-left: 12px;">
                                            @foreach($child->children as $subchild)
                                                <div style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px 10px; margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center;">
                                                    <div style="display: flex; align-items: center; gap: 6px;">
                                                        <i class="fas fa-angle-right" style="color: #94a3b8;"></i>
                                                        <span style="font-size: 13px;">{{ $subchild->title }}</span>
                                                        <span style="font-size: 11px; color: var(--text-muted);">{{ $subchild->url }}</span>
                                                    </div>
                                                    <div style="display: flex; gap: 4px;">
                                                        <button onclick="editMenu({{ json_encode($subchild) }})" class="btn btn-dark btn-sm" style="padding: 2px 5px; font-size: 10px;"><i class="fas fa-pen"></i></button>
                                                        <form action="{{ route('admin.menu.destroy', $subchild->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?');" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 2px 5px; font-size: 10px;"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right: Add / Edit Menu Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title" id="formHeaderTitle"><i class="fas fa-plus-circle" style="margin-right: 8px; color: var(--accent);"></i> Tambah Menu / Sub-Menu Baru</h3>
        </div>
        <div class="card-body">
            <form id="menuForm" action="{{ route('admin.menu.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <div class="form-group">
                    <label class="form-label">Nama Menu / Label *</label>
                    <input type="text" name="title" id="menuTitle" class="form-control" placeholder="Contoh: Layanan Spesialis / Proyek Precast" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Target URL / Link *</label>
                    <input type="text" name="url" id="menuUrl" class="form-control" placeholder="Contoh: /services atau https://..." required>
                    <small style="color: var(--text-muted); font-size: 12px;">Gunakan "/" untuk link halaman internal atau URL lengkap untuk link luar.</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Induk Menu (Parent) - Untuk Sub-Menu Bersarang</label>
                    <select name="parent_id" id="menuParentId" class="form-control">
                        <option value="">-- Tidak Ada (Jadikan Menu Utama di Atas) --</option>
                        @foreach($allMenuItems as $item)
                            <option value="{{ $item->id }}">{{ $item->title }} ({{ $item->url }})</option>
                        @endforeach
                    </select>
                    <small style="color: var(--text-muted); font-size: 12px;">Pilih induk menu jika ingin menjadikannya dropdown bersarang.</small>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Urutan Tampil (Order)</label>
                        <input type="number" name="order" id="menuOrder" class="form-control" value="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Target Jendela</label>
                        <select name="target" id="menuTarget" class="form-control">
                            <option value="_self">Tab Saat Ini (_self)</option>
                            <option value="_blank">Tab Baru (_blank)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
                    <input type="checkbox" name="is_active" id="menuActive" value="1" checked style="width: 18px; height: 18px;">
                    <label for="menuActive" style="font-size: 14px; font-weight: 500; cursor: pointer;">Tampilkan di Navbar (Aktif)</label>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 25px;">
                    <button type="submit" class="btn btn-primary" id="btnSubmitMenu" style="flex: 1;">
                        <i class="fas fa-save"></i> <span>SIMPAN MENU</span>
                    </button>
                    <button type="button" class="btn btn-dark" id="btnResetForm" onclick="resetMenuForm()" style="display: none;">
                        <i class="fas fa-times"></i> Batal Edit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function editMenu(menu) {
        document.getElementById('formHeaderTitle').innerHTML = '<i class="fas fa-edit" style="margin-right: 8px; color: var(--accent);"></i> Edit Menu: ' + menu.title;
        document.getElementById('menuForm').action = '/admin/menu/' + menu.id;
        document.getElementById('formMethod').value = 'PUT';
        
        document.getElementById('menuTitle').value = menu.title;
        document.getElementById('menuUrl').value = menu.url;
        document.getElementById('menuParentId').value = menu.parent_id || '';
        document.getElementById('menuOrder').value = menu.order || 0;
        document.getElementById('menuTarget').value = menu.target || '_self';
        document.getElementById('menuActive').checked = menu.is_active == 1;

        document.getElementById('btnSubmitMenu').innerHTML = '<i class="fas fa-save"></i> <span>UPDATE MENU</span>';
        document.getElementById('btnResetForm').style.display = 'inline-flex';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetMenuForm() {
        document.getElementById('formHeaderTitle').innerHTML = '<i class="fas fa-plus-circle" style="margin-right: 8px; color: var(--accent);"></i> Tambah Menu / Sub-Menu Baru';
        document.getElementById('menuForm').action = "{{ route('admin.menu.store') }}";
        document.getElementById('formMethod').value = 'POST';
        
        document.getElementById('menuTitle').value = '';
        document.getElementById('menuUrl').value = '';
        document.getElementById('menuParentId').value = '';
        document.getElementById('menuOrder').value = '0';
        document.getElementById('menuTarget').value = '_self';
        document.getElementById('menuActive').checked = true;

        document.getElementById('btnSubmitMenu').innerHTML = '<i class="fas fa-save"></i> <span>SIMPAN MENU</span>';
        document.getElementById('btnResetForm').style.display = 'none';
    }
</script>
@endpush

@endsection


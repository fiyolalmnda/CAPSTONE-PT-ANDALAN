@extends('layouts.dashboard')

@section('title', 'Profil - Kru Kapal | PT Andalan')
@section('page-title', 'Profil Biodata Pelaut')
@section('page-subtitle', 'Lengkapi dan perbarui data diri, orang yang bisa dihubungi ketika darurat, rekening payroll, dan domisili Anda.')

@section('main-content')
    <main class="p-5 sm:p-7 w-full flex justify-center" x-data="{
        isEditing: false,
        isSaving: false,
        csrfToken: document.querySelector('meta[name=csrf-token]')?.content || '',
        toast: { show: false, message: '' },
        profile: {{ \Illuminate\Support\Js::from($profileData) }},
        form: {
            tempat_lahir: '',
            tanggal_lahir: '',
            no_hp: '',
            nik_nama: '',
            nik_hubungan: '',
            nik_telp: '',
            nama_bank: '',
            no_rekening: '',
            domisili: ''
        },

        startEdit() {
            this.form = {
                tempat_lahir: this.profile.tempat_lahir || '',
                tanggal_lahir: this.profile.tanggal_lahir || '',
                no_hp: (this.profile.no_hp || '').replace(/[^0-9]/g, ''),
                nik_nama: this.profile.nik_nama || '',
                nik_hubungan: this.profile.nik_hubungan || '',
                nik_telp: (this.profile.nik_telp || '').replace(/[^0-9]/g, ''),
                nama_bank: this.profile.nama_bank || '',
                no_rekening: this.profile.no_rekening || '',
                domisili: this.profile.domisili || ''
            };
            this.isEditing = true;
        },

        cancelEdit() {
            this.isEditing = false;
        },

        get emergencyContactDisplay() {
            if (!this.profile.nik_nama) return '-';
            return this.profile.nik_hubungan
                ? `${this.profile.nik_nama} (${this.profile.nik_hubungan})`
                : this.profile.nik_nama;
        },

        get payrollDisplay() {
            if (!this.profile.nama_bank && !this.profile.no_rekening) return '-';
            if (this.profile.nama_bank && this.profile.no_rekening) {
                return `${this.profile.nama_bank} - ${this.profile.no_rekening}`;
            }
            return this.profile.nama_bank || this.profile.no_rekening;
        },

        async saveProfile() {
            if (this.isSaving) return;
            this.isSaving = true;
            try {
                const res = await fetch('{{ route('kru-kapal.profil.update') }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken
                    },
                    body: JSON.stringify(this.form)
                });
                const data = await res.json();
                if (!res.ok) {
                    const err = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menyimpan perubahan profil.');
                    alert(err);
                    return;
                }
                this.profile = data.profile;
                this.isEditing = false;
                this.toast.message = data.message || 'Profil berhasil diperbarui.';
                this.toast.show = true;
                setTimeout(() => { this.toast.show = false; }, 4000);
            } catch (e) {
                alert('Terjadi kesalahan koneksi saat menyimpan profil.');
            } finally {
                this.isSaving = false;
            }
        }
    }">

        <!-- Toast Notification -->
        <div x-cloak x-show="toast.show" x-transition
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3.5 rounded-xl shadow-2xl border border-sky-400 flex items-center gap-3 text-xs font-semibold"
            style="display: none;">
            <div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <span x-text="toast.message"></span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-md p-6 sm:p-8 max-w-3xl w-full">
            <!-- Header Profil + Tombol Edit -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-5 border-b border-slate-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-[#0B1E36] text-white flex items-center justify-center font-bold text-xl shrink-0">
                        {{ $initials }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $namaKru }}</h3>
                        <p class="text-xs text-slate-500 font-medium">{{ $posisiKru }}</p>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Status: {{ $statusKru }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-start sm:self-center">
                    <button
                        type="button"
                        dusk="btn-edit-profil"
                        x-show="!isEditing"
                        @click="startEdit()"
                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-xl shadow-sm transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Edit Profil</span>
                    </button>
                </div>
            </div>

            <!-- MODE TAMPIL (VIEW) -->
            <div x-show="!isEditing" class="space-y-5 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Tempat, Tanggal Lahir</label>
                        <span class="block font-semibold text-slate-900" x-text="profile.ttl_display || '-'">{{ $ttl }}</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Nomor Telepon</label>
                        <span class="block font-semibold text-slate-900" x-text="profile.no_hp || '-'">{{ $kru?->no_hp ?? '-' }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Orang yang Bisa Dihubungi Ketika Darurat</label>
                        <span class="block font-semibold text-slate-900" x-text="emergencyContactDisplay">
                            {{ $kru?->nik_nama ? $kru->nik_nama . ($kru->nik_hubungan ? ' (' . $kru->nik_hubungan . ')' : '') : '-' }}
                        </span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">No. Telepon Darurat</label>
                        <span class="block font-semibold text-slate-900" x-text="profile.nik_telp || '-'">{{ $kru?->nik_telp ?? '-' }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Bank &amp; Rekening Payroll</label>
                        <span class="block font-semibold text-slate-900" x-text="payrollDisplay">
                            {{ ($kru?->nama_bank || $kru?->no_rekening) ? trim(($kru?->nama_bank ?? '') . ' - ' . ($kru?->no_rekening ?? '')) : '-' }}
                        </span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <label class="block text-slate-400 font-bold mb-1">Email Akun</label>
                        <span class="block font-semibold text-slate-900" x-text="profile.email || '-'">{{ $emailAkun }}</span>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <label class="block text-slate-400 font-bold mb-1">Alamat Domisili</label>
                    <span class="block font-semibold text-slate-900" x-text="profile.domisili || '-'">{{ $kru?->domisili ?? ($kru?->alamat ?? '-') }}</span>
                </div>
            </div>

            <!-- MODE EDIT -->
            <form x-cloak x-show="isEditing" @submit.prevent="saveProfile()" class="space-y-5 text-xs" style="display: none;">
                <!-- Row 1: Tempat & Tanggal Lahir | Nomor Telepon -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                        <label class="block text-slate-600 font-bold">Tempat, Tanggal Lahir</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input
                                type="text"
                                dusk="profil-tempat-lahir"
                                x-model="form.tempat_lahir"
                                placeholder="Kota tempat lahir..."
                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            >
                            <input
                                type="date"
                                dusk="profil-tanggal-lahir"
                                x-model="form.tanggal_lahir"
                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            >
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                        <label class="block text-slate-600 font-bold">Nomor Telepon</label>
                        <input
                            type="tel"
                            dusk="profil-no-hp"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            x-model="form.no_hp"
                            @input="form.no_hp = $event.target.value.replace(/[^0-9]/g, '')"
                            placeholder="Contoh: 085783372898"
                            title="Nomor telepon hanya boleh berisi angka"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        >
                    </div>
                </div>

                <!-- Row 2: Orang yang Bisa Dihubungi Ketika Darurat | No. Telepon Darurat -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                        <label class="block text-slate-600 font-bold">Orang yang Bisa Dihubungi Ketika Darurat</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input
                                type="text"
                                dusk="profil-nik-nama"
                                x-model="form.nik_nama"
                                placeholder="Nama lengkap..."
                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            >
                            <select
                                dusk="profil-nik-hubungan"
                                x-model="form.nik_hubungan"
                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36] cursor-pointer"
                            >
                                <option value="">-- Pilih Hubungan --</option>
                                <option value="Ayah">Ayah</option>
                                <option value="Ibu">Ibu</option>
                                <option value="Suami">Suami</option>
                                <option value="Istri">Istri</option>
                                <option value="Anak">Anak</option>
                                <option value="Kakak">Kakak</option>
                                <option value="Adik">Adik</option>
                                <option value="Saudara">Saudara</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                        <label class="block text-slate-600 font-bold">No. Telepon Darurat</label>
                        <input
                            type="tel"
                            dusk="profil-nik-telp"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            x-model="form.nik_telp"
                            @input="form.nik_telp = $event.target.value.replace(/[^0-9]/g, '')"
                            placeholder="Contoh: 081234567890"
                            title="No. telepon darurat hanya boleh berisi angka"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                        >
                    </div>
                </div>

                <!-- Row 3: Bank & Rekening Payroll | Email Akun (Terkunci / Tidak Bisa Diedit) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                        <label class="block text-slate-600 font-bold">Bank &amp; Rekening Payroll</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input
                                type="text"
                                dusk="profil-bank"
                                x-model="form.nama_bank"
                                placeholder="Nama Bank (BCA/BRI/Mandiri)"
                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            >
                            <input
                                type="text"
                                dusk="profil-rekening"
                                x-model="form.no_rekening"
                                placeholder="Nomor rekening..."
                                class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                            >
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-100/80 border border-slate-200/80 space-y-2.5">
                        <label class="block text-slate-500 font-bold flex items-center gap-1.5">
                            <span>Email Akun</span>
                            <span class="text-[10px] font-semibold text-slate-400">(Tidak dapat diubah)</span>
                        </label>
                        <input
                            type="email"
                            :value="profile.email"
                            readonly
                            disabled
                            class="w-full px-3 py-2 bg-slate-200/70 border border-slate-300 rounded-lg text-xs font-semibold text-slate-500 cursor-not-allowed"
                        >
                    </div>
                </div>

                <!-- Row 4: Alamat Domisili -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                    <label class="block text-slate-600 font-bold">Alamat Domisili</label>
                    <textarea
                        dusk="profil-domisili"
                        x-model="form.domisili"
                        rows="2"
                        placeholder="Tuliskan kota / alamat domisili lengkap Anda..."
                        class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#0B1E36]"
                    ></textarea>
                </div>

                <!-- Footer Tombol Simpan & Batal -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button
                        type="button"
                        @click="cancelEdit()"
                        class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        dusk="btn-simpan-profil"
                        :disabled="isSaving"
                        class="inline-flex items-center gap-1.5 px-5 py-2 bg-[#0B1E36] hover:bg-[#162f52] disabled:opacity-60 text-white text-xs font-bold rounded-xl shadow-sm transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span x-text="isSaving ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection

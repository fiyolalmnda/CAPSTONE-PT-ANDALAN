@extends('layouts.dashboard')

@section('title', 'Penyusunan & Plotting Roster - Staff Crewing | PT Andalan')
@section('page-title', 'Penyusunan & Plotting Roster')
@section('page-subtitle', 'Rencana rotasi kru kapal, jadwal pergantian kru (crew change), dan persetujuan draf plotting.')

@section('main-content')
    <script>
        window.staffRosterPage = function () {
            return {
                showModal: false,
                showDetailPlottingModal: false,
                selectedRoster: null,
                detailCrewFilter: 'semua',
                detailCrewSearch: '',
                toast: { show: false, message: '' },
                showCrewListModal: false,
                selectedRosterForCrewList: null,
                crewListSearch: '',
                crewListDept: 'semua',
                openDetailModal(item) {
                    this.selectedRoster = item;
                    this.detailCrewFilter = 'semua';
                    this.detailCrewSearch = '';
                    this.showDetailPlottingModal = true;
                },
                closeDetailModal() {
                    this.showDetailPlottingModal = false;
                },
                get detailAllCrews() {
                    if (!this.selectedRoster) return [];
                    const roster = this.selectedRoster;
                    const replaced = [];
                    const usedNames = new Set();

                    (roster.crews || []).forEach(c => {
                        const isRep = Boolean(c.diganti || (c.kruOnboard && c.kruOffboard && c.kruOnboard !== c.kruOffboard));
                        if (isRep) {
                            const offName = (c.kruOffboard || c.nama || '-').trim();
                            const onName = (c.kruOnboard || c.kruPengganti || '-').trim();
                            replaced.push({
                                posisi: c.posisi || 'Crew',
                                kruOffboard: offName,
                                kruOnboard: onName,
                                isReplaced: true,
                                statusText: 'Diganti'
                            });
                            if (offName && offName !== '-') usedNames.add(offName.toLowerCase());
                            if (onName && onName !== '-') usedNames.add(onName.toLowerCase());
                        }
                    });

                    const staying = [];
                    const fullList = this.getFullCrewList(roster);
                    fullList.forEach(fc => {
                        const lower = (fc.nama || '').trim().toLowerCase();
                        if (usedNames.has(lower)) return;
                        usedNames.add(lower);
                        staying.push({
                            posisi: fc.posisi,
                            kruOffboard: '-',
                            kruOnboard: fc.nama,
                            isReplaced: false,
                            statusText: 'Tetap Onboard'
                        });
                    });

                    return [...replaced, ...staying].map((row, idx) => ({ ...row, no: idx + 1 }));
                },
                get detailReplacedCount() {
                    return this.detailAllCrews.filter(c => c.isReplaced).length;
                },
                get detailStayCount() {
                    return this.detailAllCrews.filter(c => !c.isReplaced).length;
                },
                get filteredDetailCrews() {
                    let list = this.detailAllCrews;
                    if (this.detailCrewFilter === 'diganti') {
                        list = list.filter(c => c.isReplaced);
                    } else if (this.detailCrewFilter === 'stay') {
                        list = list.filter(c => !c.isReplaced);
                    }
                    const q = (this.detailCrewSearch || '').trim().toLowerCase();
                    if (q) {
                        list = list.filter(c =>
                            (c.posisi || '').toLowerCase().includes(q) ||
                            (c.kruOffboard || '').toLowerCase().includes(q) ||
                            (c.kruOnboard || '').toLowerCase().includes(q)
                        );
                    }
                    return list;
                },
                getMasterName(item) {
                    if (!item) return 'Capt. Surya Darmawan';
                    if (item.master) return item.master;
                    const found = (item.crews || []).find(c => c.posisi === 'Nahkoda');
                    return found ? (found.nama || found.kruOnboard || found.kruOffboard) : 'Capt. Surya Darmawan';
                },
                getChiefEngName(item) {
                    if (!item) return 'Bambang Sudibyo';
                    if (item.kkm) return item.kkm;
                    const found = (item.crews || []).find(c => c.posisi === 'Chief Engineer');
                    return found ? (found.nama || found.kruOnboard || found.kruOffboard) : 'Bambang Sudibyo';
                },
                openViewAllCrewModal(item) {
                    this.selectedRosterForCrewList = item;
                    this.crewListSearch = '';
                    this.crewListDept = 'semua';
                    this.showCrewListModal = true;
                },
                getFullCrewList(item) {
                    if (!item) return [];
                    if (item.fullCrewList && item.fullCrewList.length > 0) return item.fullCrewList;

                    const master = this.getMasterName(item);
                    const kkm = this.getChiefEngName(item);

                    const list = [
                        // Deck Officers
                        { no: 1, dept: 'deck', posisi: 'Nahkoda (Master)', nama: master, seamanBook: 'SP-102931-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 2, dept: 'deck', posisi: 'Chief Officer', nama: 'Ahmad Fauzan', seamanBook: 'SP-102932-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 3, dept: 'deck', posisi: 'Second Officer', nama: 'Agus Wijaya', seamanBook: 'SP-102933-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 4, dept: 'deck', posisi: 'Third Officer', nama: 'Surya Saputra', seamanBook: 'SP-102934-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 5, dept: 'deck', posisi: 'Deck Cadet', nama: 'Ardiansyah Pratama', seamanBook: 'SP-102935-C', mcu: 'Fit to Sea Duty', status: 'Onboard' },

                        // Engine Officers
                        { no: 6, dept: 'engine', posisi: 'Chief Engineer (KKM)', nama: kkm, seamanBook: 'SP-203841-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 7, dept: 'engine', posisi: 'Second Engineer', nama: 'Hendra Wijaya', seamanBook: 'SP-203842-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 8, dept: 'engine', posisi: 'Third Engineer', nama: 'Yanto Suroso', seamanBook: 'SP-203843-A', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 9, dept: 'engine', posisi: 'Fourth Engineer', nama: 'Wahyu Hidayat', seamanBook: 'SP-203844-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 10, dept: 'engine', posisi: 'Electrician', nama: 'Rian Hidayat', seamanBook: 'SP-203845-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },

                        // Deck Ratings
                        { no: 11, dept: 'deck', posisi: 'Bosun', nama: 'Eko Prasetyo', seamanBook: 'SP-304101-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 12, dept: 'deck', posisi: 'Able Seaman 1', nama: 'Joko Susilo', seamanBook: 'SP-304102-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 13, dept: 'deck', posisi: 'Able Seaman 2', nama: 'Budi Santoso', seamanBook: 'SP-304103-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 14, dept: 'deck', posisi: 'Able Seaman 3', nama: 'Rudi Hartono', seamanBook: 'SP-304104-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 15, dept: 'deck', posisi: 'Able Seaman 4', nama: 'Wahyu Setiawan', seamanBook: 'SP-304105-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 16, dept: 'deck', posisi: 'Able Seaman 5', nama: 'Dedi Kurniawan', seamanBook: 'SP-304106-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 17, dept: 'deck', posisi: 'Ordinary Seaman 1', nama: 'Ilham Fauzi', seamanBook: 'SP-304107-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 18, dept: 'deck', posisi: 'Ordinary Seaman 2', nama: 'Asep Sunarya', seamanBook: 'SP-304108-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 19, dept: 'deck', posisi: 'Ordinary Seaman 3', nama: 'Doni Tata', seamanBook: 'SP-304109-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                        { no: 20, dept: 'deck', posisi: 'Ordinary Seaman 4', nama: 'Bagus Prakoso', seamanBook: 'SP-304110-B', mcu: 'Fit to Sea Duty', status: 'Onboard' },
                    ];

                    const namesPool = ['Slamet Riyadi', 'Bambang Irawan', 'Fajar Maulana', 'Fajar Nugraha', 'Dimas Wahyudi', 'Arif Rahman', 'Teguh Wibowo', 'Rio Pratama', 'Hadi Sucipto', 'Gilang Ramadhan', 'Bayu Pratama', 'Indra Kusuma', 'Rizky Kurnia', 'Aditya Nugroho', 'Farhan Ramadhan', 'Kevin Sanjaya', 'Dodi Setiawan', 'Siti Rahma', 'Ratna Sari', 'Dewi Lestari', 'Agus Salim', 'Herman Susanto', 'Tri Wahyudi', 'Yusuf Habibi', 'Lukman Hakim', 'Soni Prasetya', 'Dani Ramdani', 'Galih Permana', 'Reza Pahlevi', 'Anwar Sadat', 'Ridwan Kamil', 'Tommy Gunawan', 'Irwan Siregar', 'Zainal Abidin', 'Mulyono', 'Subagyo', 'Darsono', 'Supardi', 'Hariyanto', 'Sugeng'];

                    for (let i = 21; i <= 60; i++) {
                        const isEngine = i <= 45;
                        const dept = isEngine ? 'engine' : (i <= 55 ? 'deck' : 'catering');
                        const pos = isEngine
                            ? (i <= 35 ? 'Oiler ' + (i - 20) : 'Wiper ' + (i - 35))
                            : (i <= 55 ? 'Rating Dek ' + (i - 45) : 'Steward / Cook ' + (i - 55));
                        const pName = namesPool[(i - 21) % namesPool.length] + (i > 40 ? ' ' + String.fromCharCode(65 + (i % 26)) : '');
                        list.push({
                            no: i,
                            dept: dept,
                            posisi: pos,
                            nama: pName,
                            seamanBook: 'SP-' + (304000 + i) + '-B',
                            mcu: 'Fit to Sea Duty',
                            status: 'Onboard'
                        });
                    }

                    item.fullCrewList = list;
                    return list;
                },
                get modalCrewList() {
                    if (!this.selectedRosterForCrewList) return [];
                    let list = this.getFullCrewList(this.selectedRosterForCrewList);
                    if (this.crewListDept !== 'semua') {
                        list = list.filter(c => c.dept === this.crewListDept);
                    }
                    if (this.crewListSearch && this.crewListSearch.trim() !== '') {
                        const q = this.crewListSearch.toLowerCase().trim();
                        list = list.filter(c =>
                            c.nama.toLowerCase().includes(q) ||
                            c.posisi.toLowerCase().includes(q) ||
                            (c.seamanBook && c.seamanBook.toLowerCase().includes(q))
                        );
                    }
                    return list;
                },
                dataKru: [
                    { nama: 'Capt. Surya Darmawan', posisi: 'Nahkoda', status: 'Onboard' },
                    { nama: 'Capt. Hendro Santoso', posisi: 'Nahkoda', status: 'Offboard' },
                    { nama: 'Ahmad Fauzan', posisi: 'Chief Officer', status: 'Onboard' },
                    { nama: 'Irwan Setiawan', posisi: 'Chief Officer', status: 'Offboard' },
                    { nama: 'Agus Wijaya', posisi: 'Second Officer', status: 'Onboard' },
                    { nama: 'Surya Saputra', posisi: 'Second Officer', status: 'Offboard' },
                    { nama: 'Bambang Sudibyo', posisi: 'Chief Engineer', status: 'Onboard' },
                    { nama: 'Kurniawan Pratama', posisi: 'Chief Engineer', status: 'Offboard' },
                    { nama: 'Hendra Wijaya', posisi: 'Second Engineer', status: 'Onboard' },
                    { nama: 'Rizky Maulana', posisi: 'Second Engineer', status: 'Offboard' },
                    { nama: 'Diki Pratama', posisi: 'Second Engineer', status: 'Offboard' },
                    { nama: 'Yanto Suroso', posisi: 'Third Engineer', status: 'Onboard' },
                    { nama: 'Wahyu Hidayat', posisi: 'Third Engineer', status: 'Offboard' },
                    { nama: 'Eko Prasetyo', posisi: 'Bosun', status: 'Onboard' },
                    { nama: 'Bambang Irawan', posisi: 'Bosun', status: 'Offboard' },
                    { nama: 'Joko Susilo', posisi: 'Able Seaman', status: 'Onboard' },
                    { nama: 'Budi Santoso', posisi: 'Able Seaman', status: 'Offboard' },
                    { nama: 'Diki Prasetyo', posisi: 'Able Seaman', status: 'Offboard' },
                    { nama: 'Fajar Maulana', posisi: 'Oiler', status: 'Onboard' },
                    { nama: 'Dedi Kurniawan', posisi: 'Oiler', status: 'Offboard' },
                    { nama: 'Fajar Nugraha', posisi: 'Oiler', status: 'Offboard' },
                    { nama: 'Rudi Hartono', posisi: 'Chef', status: 'Onboard' },
                    { nama: 'Siti Rahma', posisi: 'Chef', status: 'Offboard' },
                    { nama: 'Teguh Wibowo', posisi: 'Mess Man', status: 'Onboard' },
                    { nama: 'Ilham Fauzi', posisi: 'Mess Man', status: 'Offboard' },
                    { nama: 'Ardiansyah', posisi: 'Cadet Deck', status: 'Onboard' },
                    { nama: 'Dimas Pratama', posisi: 'Cadet Deck', status: 'Offboard' },
                    { nama: 'Dimas Wahyudi', posisi: 'Cadet Engine', status: 'Onboard' },
                    { nama: 'Arif Rahman', posisi: 'Cadet Engine', status: 'Offboard' }
                ],
                quickInput: {
                    nama: '',
                    posisi: 'Able Seaman'
                },
                showSuggestions: false,
                suggestionList: [],
                highlightedIndex: -1,
                quickFeedback: {
                    show: false,
                    text: ''
                },
                filterSuggestions() {
                    const q = (this.quickInput.nama || '').trim().toLowerCase();
                    if (q.length === 0) {
                        this.suggestionList = this.dataKru.slice(0, 6);
                    } else {
                        this.suggestionList = this.dataKru.filter(k =>
                            k.nama.toLowerCase().includes(q) ||
                            k.posisi.toLowerCase().includes(q)
                        ).slice(0, 8);
                    }
                    this.highlightedIndex = -1;
                    const exactMatch = this.dataKru.find(k => k.nama.toLowerCase() === q);
                    if (exactMatch && exactMatch.posisi) {
                        this.quickInput.posisi = exactMatch.posisi;
                    }
                },
                chooseSuggestion(item) {
                    this.quickInput.nama = item.nama;
                    if (item.posisi) {
                        this.quickInput.posisi = item.posisi;
                    }
                    this.showSuggestions = false;
                    this.$nextTick(() => {
                        if (this.$refs.quickCrewInput) {
                            this.$refs.quickCrewInput.focus();
                        }
                    });
                },
                selectNextSuggestion() {
                    if (!this.showSuggestions || this.suggestionList.length === 0) {
                        this.showSuggestions = true;
                        this.filterSuggestions();
                        return;
                    }
                    if (this.highlightedIndex < this.suggestionList.length - 1) {
                        this.highlightedIndex++;
                    } else {
                        this.highlightedIndex = 0;
                    }
                    if (this.suggestionList[this.highlightedIndex]) {
                        this.quickInput.nama = this.suggestionList[this.highlightedIndex].nama;
                        this.quickInput.posisi = this.suggestionList[this.highlightedIndex].posisi;
                    }
                },
                selectPrevSuggestion() {
                    if (!this.showSuggestions || this.suggestionList.length === 0) return;
                    if (this.highlightedIndex > 0) {
                        this.highlightedIndex--;
                    } else {
                        this.highlightedIndex = this.suggestionList.length - 1;
                    }
                    if (this.suggestionList[this.highlightedIndex]) {
                        this.quickInput.nama = this.suggestionList[this.highlightedIndex].nama;
                        this.quickInput.posisi = this.suggestionList[this.highlightedIndex].posisi;
                    }
                },
                handleQuickEnter() {
                    const rawNama = (this.quickInput.nama || '').trim();
                    if (!rawNama) {
                        if (this.$refs.quickCrewInput) this.$refs.quickCrewInput.focus();
                        return;
                    }

                    item.fullCrewList = list;
                    return list;
                },
                get modalCrewList() {
                    if (!this.selectedRosterForCrewList) return [];
                    let list = this.getFullCrewList(this.selectedRosterForCrewList);
                    if (this.crewListDept !== 'semua') {
                        list = list.filter(c => c.dept === this.crewListDept);
                    }
                    if (this.crewListSearch && this.crewListSearch.trim() !== '') {
                        const q = this.crewListSearch.toLowerCase().trim();
                        list = list.filter(c =>
                            c.nama.toLowerCase().includes(q) ||
                            c.posisi.toLowerCase().includes(q) ||
                            (c.seamanBook && c.seamanBook.toLowerCase().includes(q))
                        );
                    }
                    return list;
                },
                dataKru: [
                    { nama: 'Capt. Surya Darmawan', posisi: 'Nahkoda', status: 'Onboard' },
                    { nama: 'Capt. Hendro Santoso', posisi: 'Nahkoda', status: 'Offboard' },
                    { nama: 'Ahmad Fauzan', posisi: 'Chief Officer', status: 'Onboard' },
                    { nama: 'Irwan Setiawan', posisi: 'Chief Officer', status: 'Offboard' },
                    { nama: 'Agus Wijaya', posisi: 'Second Officer', status: 'Onboard' },
                    { nama: 'Surya Saputra', posisi: 'Second Officer', status: 'Offboard' },
                    { nama: 'Rizky Billar', posisi: 'Second Officer', status: 'Offboard' },
                    { nama: 'Bambang Sudibyo', posisi: 'Chief Engineer', status: 'Onboard' },
                    { nama: 'Kurniawan Pratama', posisi: 'Chief Engineer', status: 'Offboard' },
                    { nama: 'Hendra Wijaya', posisi: 'Second Engineer', status: 'Onboard' },
                    { nama: 'Rizky Maulana', posisi: 'Second Engineer', status: 'Offboard' },
                    { nama: 'Diki Pratama', posisi: 'Second Engineer', status: 'Offboard' },
                    { nama: 'Yanto Suroso', posisi: 'Third Engineer', status: 'Onboard' },
                    { nama: 'Wahyu Hidayat', posisi: 'Third Engineer', status: 'Offboard' },
                    { nama: 'Eko Prasetyo', posisi: 'Bosun', status: 'Onboard' },
                    { nama: 'Bambang Irawan', posisi: 'Bosun', status: 'Offboard' },
                    { nama: 'Joko Susilo', posisi: 'Able Seaman', status: 'Onboard' },
                    { nama: 'Budi Santoso', posisi: 'Able Seaman', status: 'Offboard' },
                    { nama: 'Diki Prasetyo', posisi: 'Able Seaman', status: 'Offboard' },
                    { nama: 'Rizky Ridho', posisi: 'Able Seaman', status: 'Offboard' },
                    { nama: 'Fajar Maulana', posisi: 'Oiler', status: 'Onboard' },
                    { nama: 'Dedi Kurniawan', posisi: 'Oiler', status: 'Offboard' },
                    { nama: 'Rizky Ramadhan', posisi: 'Oiler', status: 'Offboard' },
                    { nama: 'Fajar Nugraha', posisi: 'Oiler', status: 'Offboard' },
                    { nama: 'Rudi Hartono', posisi: 'Chef', status: 'Onboard' },
                    { nama: 'Siti Rahma', posisi: 'Chef', status: 'Offboard' },
                    { nama: 'Teguh Wibowo', posisi: 'Mess Man', status: 'Onboard' },
                    { nama: 'Ilham Fauzi', posisi: 'Mess Man', status: 'Offboard' },
                    { nama: 'Ardiansyah', posisi: 'Cadet Deck', status: 'Onboard' },
                    { nama: 'Dimas Pratama', posisi: 'Cadet Deck', status: 'Offboard' },
                    { nama: 'Dimas Wahyudi', posisi: 'Cadet Engine', status: 'Onboard' },
                    { nama: 'Arif Rahman', posisi: 'Cadet Engine', status: 'Offboard' }
                ],
                crewSearchQuery: '',
                showSuggestions: false,
                suggestionList: [],
                highlightedIndex: -1,
                filterCrewSuggestions() {
                    const q = (this.crewSearchQuery || '').trim().toLowerCase();
                    // Rekomendasi HANYA muncul saat user mengetik nama (tidak muncul saat input kosong)
                    if (q.length === 0) {
                        this.suggestionList = [];
                        this.showSuggestions = false;
                        this.highlightedIndex = -1;
                        return;
                    }

                    // Dapatkan nama-nama kru yang sudah masuk ke daftar untuk mencegah duplikasi
                    const existingNames = new Set();
                    (this.form.crews || []).forEach(c => {
                        if (c.nama && c.nama.trim()) existingNames.add(c.nama.trim().toLowerCase());
                        if (c.kruPengganti && c.kruPengganti.trim()) existingNames.add(c.kruPengganti.trim().toLowerCase());
                        if (c.kruOffboard && c.kruOffboard.trim()) existingNames.add(c.kruOffboard.trim().toLowerCase());
                        if (c.kruOnboard && c.kruOnboard.trim()) existingNames.add(c.kruOnboard.trim().toLowerCase());
                    });

                    // Filter kru: harus cocok dengan ketikan DAN belum pernah ditambahkan
                    this.suggestionList = this.dataKru.filter(k => {
                        const nameLower = (k.nama || '').trim().toLowerCase();
                        if (existingNames.has(nameLower)) {
                            return false; // Jangan munculkan orang yang sudah ada di tabel
                        }
                        return nameLower.includes(q) || ((k.posisi || '').toLowerCase().includes(q));
                    }).slice(0, 8);

                    this.showSuggestions = this.suggestionList.length > 0;
                    this.highlightedIndex = -1;
                },
                addCrewFromSuggestion(item) {
                    if (!item || !item.nama) return;
                    const cleanName = item.nama.trim();

                    // Validasi anti duplikasi: cek apakah nama kru sudah pernah ditambahkan
                    const isAlreadyInList = (this.form.crews || []).some(c => {
                        const n = (c.nama || '').trim().toLowerCase();
                        const kp = (c.kruPengganti || '').trim().toLowerCase();
                        const ko = (c.kruOffboard || '').trim().toLowerCase();
                        const kn = (c.kruOnboard || '').trim().toLowerCase();
                        const target = cleanName.toLowerCase();
                        return n === target || kp === target || ko === target || kn === target;
                    });

                    if (isAlreadyInList) {
                        alert(`Kru '${cleanName}' sudah ada di dalam daftar formasi kapal ini! Tidak dapat menambahkan kru yang sama lebih dari satu kali.`);
                        this.crewSearchQuery = '';
                        this.showSuggestions = false;
                        this.suggestionList = [];
                        this.highlightedIndex = -1;
                        return;
                    }
                    const newCrew = {
                        posisi: item.posisi || 'Able Seaman',
                        nama: cleanName,
                        diganti: false,
                        kruPengganti: '',
                        posisiPengganti: item.posisi || 'Able Seaman',
                        isNew: this.form.isEdit ? true : false
                    };
                    if (this.form.crews.length === 1 && (!this.form.crews[0].nama || this.form.crews[0].nama.trim() === '')) {
                        this.form.crews[0] = newCrew;
                    } else {
                        this.form.crews.push(newCrew);
                    }
                    this.crewSearchQuery = '';
                    this.showSuggestions = false;
                    this.suggestionList = [];
                    this.highlightedIndex = -1;
                    this.$nextTick(() => {
                        if (this.$refs.crewSearchInput) {
                            this.$refs.crewSearchInput.focus();
                        }
                        if (this.$refs.crewSearchInputEdit) {
                            this.$refs.crewSearchInputEdit.focus();
                        }
                    });
                },
                handleSearchEnter() {
                    if (this.highlightedIndex >= 0 && this.suggestionList[this.highlightedIndex]) {
                        this.addCrewFromSuggestion(this.suggestionList[this.highlightedIndex]);
                        return;
                    }
                    const q = (this.crewSearchQuery || '').trim();
                    if (!q) {
                        if (this.$refs.crewSearchInput) this.$refs.crewSearchInput.focus();
                        if (this.$refs.crewSearchInputEdit) this.$refs.crewSearchInputEdit.focus();
                        return;
                    }

                    /* Cek apakah kru sudah ada di daftar */
                    const isAlreadyInList = (this.form.crews || []).some(c => {
                        const n = (c.nama || '').trim().toLowerCase();
                        const kp = (c.kruPengganti || '').trim().toLowerCase();
                        const ko = (c.kruOffboard || '').trim().toLowerCase();
                        const kn = (c.kruOnboard || '').trim().toLowerCase();
                        const target = q.toLowerCase();
                        return n === target || kp === target || ko === target || kn === target;
                    });
                    if (isAlreadyInList) {
                        alert(`Kru '${q}' sudah ada di dalam daftar formasi kapal ini! Tidak dapat menambahkan kru yang sama.`);
                        this.crewSearchQuery = '';
                        this.showSuggestions = false;
                        this.suggestionList = [];
                        this.highlightedIndex = -1;
                        return;
                    }

                    if (this.suggestionList.length > 0) {
                        this.addCrewFromSuggestion(this.suggestionList[0]);
                        return;
                    }

                    const exactMatch = this.dataKru.find(k => k.nama.toLowerCase() === q.toLowerCase());
                    if (exactMatch) {
                        this.addCrewFromSuggestion(exactMatch);
                        return;
                    }

                    this.addCrewFromSuggestion({
                        nama: q,
                        posisi: 'Able Seaman',
                        status: 'Offboard'
                    });
                },
                highlightNext() {
                    if (!this.showSuggestions || this.suggestionList.length === 0) return;
                    this.highlightedIndex = (this.highlightedIndex + 1) % this.suggestionList.length;
                },
                highlightPrev() {
                    if (!this.showSuggestions || this.suggestionList.length === 0) return;
                    this.highlightedIndex = (this.highlightedIndex - 1 + this.suggestionList.length) % this.suggestionList.length;
                },
                handleRowEnter(index) {
                    this.addEmptyCrew();
                },
                addEmptyCrew() {
                    this.form.crews.push({
                        posisi: 'Able Seaman',
                        nama: '',
                        diganti: false,
                        kruPengganti: '',
                        posisiPengganti: 'Able Seaman',
                        isNew: this.form.isEdit ? true : false
                    });
                },
                removeCrew(index) {
                    if (this.form.crews.length > 1) {
                        this.form.crews.splice(index, 1);
                    } else {
                        this.form.crews = [{
                            posisi: 'Able Seaman',
                            nama: '',
                            diganti: false,
                            kruPengganti: '',
                            posisiPengganti: 'Able Seaman',
                            isNew: this.form.isEdit ? true : false
                        }];
                    }
                },
                syncCrewPosisi(crew) {
                    const found = this.dataKru.find(k => k.nama.toLowerCase() === (crew.nama || '').toLowerCase());
                    if (found && found.posisi) {
                        crew.posisi = found.posisi;
                    }
                },
                syncPenggantiPosisi(crew) {
                    const found = this.dataKru.find(k => k.nama.toLowerCase() === (crew.kruPengganti || '').toLowerCase());
                    if (found && found.posisi) {
                        crew.posisiPengganti = found.posisi;
                    }
                },
                activeTab: 'semua', // 'semua', 'draf', 'diajukan', 'disetujui', 'revisi'
                filterBulan: 'semua', // 'semua', '2026-10', '2026-11', '2026-12', '2027-01'
                filterKapal: 'semua',
                searchQuery: '',
                form: {
                    id: null,
                    isEdit: false,
                    editMode: 'tambah',
                    kapal: 'MV Samudra Raya',
                    pelabuhan: 'Pelabuhan Tanjung Priok',
                    tanggal: '2026-11-28',
                    durasi: '3 Bulan',
                    alasan: '',
                    catatan: '',
                    crews: [
                        { posisi: 'Nahkoda', nama: '', diganti: false, kruPengganti: '', alasan: '' }
                    ],
                    replaceCrews: []
                },
                rosters: [
                    {
                        id: 'ROT-2026-001',
                        kapal: 'MV Samudra Raya',
                        pelabuhan: 'Pelabuhan Kalimantan',
                        tanggal: '21 November 2026',
                        rawDate: '2026-11-21',
                        bulan: '2026-11',
                        bulanLabel: 'November 2026',
                        durasi: '6 Bulan',
                        alasan: 'Selesai Masa Kontrak Normal',
                        catatan: 'Dokumen MCU Fit to Work dan STCW kru onboard telah terverifikasi lengkap.',
                        status: 'Review Manager',
                        badgeClass: 'bg-sky-50 text-sky-700 border-sky-100',
                        crews: [
                            { posisi: 'Second Engineer', kruOffboard: 'Hendra Wijaya', kruOnboard: 'Rizky Maulana' },
                            { posisi: 'Oiler', kruOffboard: 'Fajar Maulana', kruOnboard: 'Dedi Kurniawan' }
                        ]
                    },
                    {
                        id: 'ROT-2026-002',
                        kapal: 'MV Laut Sejahtera',
                        pelabuhan: 'Pelabuhan Tanjung Priok',
                        tanggal: '23 November 2026',
                        rawDate: '2026-11-23',
                        bulan: '2026-11',
                        bulanLabel: 'November 2026',
                        durasi: '6 Bulan',
                        alasan: 'Rotasi Terjadwal Reguler',
                        catatan: 'Koordinasi serah terima tugas perwira & rating dek di dermaga barat.',
                        status: 'Approval Executive',
                        badgeClass: 'bg-amber-50 text-amber-700 border-amber-100',
                        crews: [
                            { posisi: 'Able Seaman', kruOffboard: 'Joko Susilo', kruOnboard: 'Budi Santoso' },
                            { posisi: 'Third Engineer', kruOffboard: 'Yanto Suroso', kruOnboard: 'Wahyu Hidayat' }
                        ]
                    },
                    {
                        id: 'ROT-2026-003',
                        kapal: 'MV Baruna Jaya',
                        pelabuhan: 'Pelabuhan Banyuwangi',
                        tanggal: '25 November 2026',
                        rawDate: '2026-11-25',
                        bulan: '2026-11',
                        bulanLabel: 'November 2026',
                        durasi: '3 Bulan',
                        alasan: 'Selesai Praktik / Cadet Exchange',
                        catatan: 'Sertifikat BST Cadet Deck baru belum diunggah di modul dokumen.',
                        status: 'Perlu Revisi',
                        badgeClass: 'bg-rose-50 text-rose-700 border-rose-100',
                        crews: [
                            { posisi: 'Cadet Deck', kruOffboard: 'Ardiansyah', kruOnboard: 'Dimas Pratama' },
                            { posisi: 'Able Seaman', kruOffboard: 'Rudi Hartono', kruOnboard: 'Fajar Nugraha' }
                        ]
                    },
                    {
                        id: 'ROT-2026-004',
                        kapal: 'MV Trans Borneo',
                        pelabuhan: 'Pelabuhan Kalimantan',
                        tanggal: '05 Desember 2026',
                        rawDate: '2026-12-05',
                        bulan: '2026-12',
                        bulanLabel: 'Desember 2026',
                        durasi: '6 Bulan',
                        alasan: 'Penugasan Formasi Penuh (Tanpa Rotasi)',
                        catatan: 'Seluruh perwira dan rating kapal dalam kondisi fit to work dengan masa berlaku sertifikat STCW dan MCU aman hingga 2027. Jadwal pelayaran beroperasi penuh tanpa ada pergantian kru.',
                        status: 'Disetujui',
                        badgeClass: 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        crews: [
                            { posisi: 'Nahkoda', nama: 'Capt. Surya Darmawan', diganti: false, kruOffboard: 'Capt. Surya Darmawan', kruOnboard: 'Capt. Surya Darmawan' },
                            { posisi: 'Chief Officer', nama: 'Ahmad Fauzan', diganti: false, kruOffboard: 'Ahmad Fauzan', kruOnboard: 'Ahmad Fauzan' },
                            { posisi: 'Chief Engineer', nama: 'Bambang Sudibyo', diganti: false, kruOffboard: 'Bambang Sudibyo', kruOnboard: 'Bambang Sudibyo' },
                            { posisi: 'Second Engineer', nama: 'Hendra Wijaya', diganti: false, kruOffboard: 'Hendra Wijaya', kruOnboard: 'Hendra Wijaya' },
                            { posisi: 'Able Seaman', nama: 'Joko Susilo', diganti: false, kruOffboard: 'Joko Susilo', kruOnboard: 'Joko Susilo' }
                        ]
                    },
                    {
                        id: 'ROT-2026-005',
                        kapal: 'MV Nusantara Satu',
                        pelabuhan: 'Pelabuhan Tanjung Priok',
                        tanggal: '12 Desember 2026',
                        rawDate: '2026-12-12',
                        bulan: '2026-12',
                        bulanLabel: 'Desember 2026',
                        durasi: '6 Bulan',
                        alasan: 'Penugasan Formasi Penuh (Tanpa Rotasi)',
                        catatan: 'Formasi kru kargo antar pulau lengkap, telah melewati verifikasi dokumen berkala dan siap berlayar tanpa pergantian personel.',
                        status: 'Review Manager',
                        badgeClass: 'bg-sky-50 text-sky-700 border-sky-100',
                        crews: [
                            { posisi: 'Nahkoda', nama: 'Capt. Hendro Santoso', diganti: false, kruOffboard: 'Capt. Hendro Santoso', kruOnboard: 'Capt. Hendro Santoso' },
                            { posisi: 'Second Officer', nama: 'Surya Saputra', diganti: false, kruOffboard: 'Surya Saputra', kruOnboard: 'Surya Saputra' },
                            { posisi: 'Third Engineer', nama: 'Wahyu Hidayat', diganti: false, kruOffboard: 'Wahyu Hidayat', kruOnboard: 'Wahyu Hidayat' },
                            { posisi: 'Chef', nama: 'Rudi Hartono', diganti: false, kruOffboard: 'Rudi Hartono', kruOnboard: 'Rudi Hartono' }
                        ]
                    },
                    {
                        id: 'ROT-2026-006',
                        kapal: 'MV Baruna Jaya',
                        pelabuhan: 'Pelabuhan Banyuwangi',
                        tanggal: '18 Desember 2026',
                        rawDate: '2026-12-18',
                        bulan: '2026-12',
                        bulanLabel: 'Desember 2026',
                        durasi: '6 Bulan',
                        alasan: 'Rotasi Terjadwal Reguler',
                        catatan: 'Pergantian perwira kamar mesin untuk persiapan docking rutin.',
                        status: 'Review Manager',
                        badgeClass: 'bg-sky-50 text-sky-700 border-sky-100',
                        crews: [
                            { posisi: 'Chief Engineer', kruOffboard: 'Bambang Sudibyo', kruOnboard: 'Kurniawan Pratama' },
                            { posisi: 'Second Engineer', kruOffboard: 'Hendra Wijaya', kruOnboard: 'Rizky Maulana' }
                        ]
                    },
                    {
                        id: 'ROT-2026-007',
                        kapal: 'MV Laut Sejahtera',
                        pelabuhan: 'Pelabuhan Kalimantan',
                        tanggal: '27 Desember 2026',
                        rawDate: '2026-12-27',
                        bulan: '2026-12',
                        bulanLabel: 'Desember 2026',
                        durasi: '6 Bulan',
                        alasan: 'Rotasi Terjadwal Reguler',
                        catatan: 'Sudah lolos review Crewing Manager, menunggu tanda tangan final Executive.',
                        status: 'Approval Executive',
                        badgeClass: 'bg-amber-50 text-amber-700 border-amber-100',
                        crews: [
                            { posisi: 'Bosun', kruOffboard: 'Eko Prasetyo', kruOnboard: 'Bambang Irawan' },
                            { posisi: 'Able Seaman', kruOffboard: 'Joko Susilo', kruOnboard: 'Budi Santoso' }
                        ]
                    },
                    {
                        id: 'ROT-2027-001',
                        kapal: 'MV Nusantara Satu',
                        pelabuhan: 'Pelabuhan Banyuwangi',
                        tanggal: '15 Januari 2027',
                        rawDate: '2027-01-15',
                        bulan: '2027-01',
                        bulanLabel: 'Januari 2027',
                        durasi: '6 Bulan',
                        alasan: 'Selesai Masa Kontrak Normal',
                        catatan: 'Penugasan awal tahun 2027 untuk rute perairan timur nusantara.',
                        status: 'Review Manager',
                        badgeClass: 'bg-sky-50 text-sky-700 border-sky-100',
                        crews: [
                            { posisi: 'Second Officer', kruOffboard: 'Agus Wijaya', kruOnboard: 'Surya Saputra' },
                            { posisi: 'Oiler', kruOffboard: 'Fajar Maulana', kruOnboard: 'Dedi Kurniawan' }
                        ]
                    },
                    {
                        id: 'ROT-2027-002',
                        kapal: 'MV Samudra Raya',
                        pelabuhan: 'Pelabuhan Kalimantan',
                        tanggal: '24 Januari 2027',
                        rawDate: '2027-01-24',
                        bulan: '2027-01',
                        bulanLabel: 'Januari 2027',
                        durasi: '3 Bulan',
                        alasan: 'Selesai Praktik / Cadet Exchange',
                        catatan: 'Draf usulan pertukaran kadet pelayaran gelombang I tahun 2027.',
                        status: 'Draf',
                        badgeClass: 'bg-slate-100 text-slate-700 border-slate-200',
                        crews: [
                            { posisi: 'Cadet Deck', kruOffboard: 'Ardiansyah', kruOnboard: 'Dimas Pratama' },
                            { posisi: 'Cadet Engine', kruOffboard: 'Dimas Wahyudi', kruOnboard: 'Arif Rahman' }
                        ]
                    },
                    {
                        id: 'ROT-2026-000',
                        kapal: 'MV Trans Borneo',
                        pelabuhan: 'Pelabuhan Tanjung Priok',
                        tanggal: '28 Oktober 2026',
                        rawDate: '2026-10-28',
                        bulan: '2026-10',
                        bulanLabel: 'Oktober 2026',
                        durasi: '6 Bulan',
                        alasan: 'Rotasi Terjadwal Reguler',
                        catatan: 'Rotasi bulan lalu telah disetujui penuh & kru sudah berlayar onboard.',
                        status: 'Disetujui',
                        badgeClass: 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        crews: [
                            { posisi: 'Chief Officer', kruOffboard: 'Ahmad Fauzan', kruOnboard: 'Irwan Setiawan' },
                            { posisi: 'Third Engineer', kruOffboard: 'Yanto Suroso', kruOnboard: 'Wahyu Hidayat' }
                        ]
                    }
                ],
                init() {
                    if (new URLSearchParams(window.location.search).get('create') === '1') {
                        this.openCreateModal();
                    }
                },
                get countDraf() {
                    return this.rosters.filter(r => r.status === 'Draf').length;
                },
                get countDiajukan() {
                    return this.rosters.filter(r => r.status === 'Review Manager' || r.status === 'Approval Executive').length;
                },
                get countDisetujui() {
                    return this.rosters.filter(r => r.status === 'Disetujui').length;
                },
                get countRevisi() {
                    return this.rosters.filter(r => r.status === 'Perlu Revisi').length;
                },
                get totalKruCount() {
                    return this.rosters.reduce((acc, r) => acc + (r.crews ? r.crews.length : 1), 0);
                },
                get filteredRosters() {
                    return this.rosters.filter(r => {
                        // Tab Status Filter
                        if (this.activeTab === 'draf' && r.status !== 'Draf') return false;
                        if (this.activeTab === 'diajukan' && r.status !== 'Review Manager' && r.status !== 'Approval Executive') return
                        false;
                        if (this.activeTab === 'disetujui' && r.status !== 'Disetujui') return false;
                        if (this.activeTab === 'revisi' && r.status !== 'Perlu Revisi') return false;

                        // Bulan Filter
                        if (this.filterBulan !== 'semua' && r.bulan !== this.filterBulan) return false;

                        // Search Query
                        if (this.searchQuery && this.searchQuery.trim() !== '') {
                            const q = this.searchQuery.toLowerCase().trim();
                            const matchKapal = r.kapal.toLowerCase().includes(q);
                            const matchPelabuhan = r.pelabuhan.toLowerCase().includes(q);
                            const matchId = r.id.toLowerCase().includes(q);
                            const matchCrew = (r.crews || []).some(c =>
                                (c.nama && c.nama.toLowerCase().includes(q)) ||
                                (c.kruOffboard && c.kruOffboard.toLowerCase().includes(q)) ||
                                (c.kruOnboard && c.kruOnboard.toLowerCase().includes(q)) ||
                                (c.kruPengganti && c.kruPengganti.toLowerCase().includes(q)) ||
                                (c.posisi && c.posisi.toLowerCase().includes(q))
                            );
                            if (!matchKapal && !matchPelabuhan && !matchId && !matchCrew) return false;
                        }

                        return true;
                    });
                },
                resetFilters() {
                    this.activeTab = 'semua';
                    this.filterBulan = 'semua';
                    this.filterKapal = 'semua';
                    this.searchQuery = '';
                },
                publishDraft(id) {
                    const item = this.rosters.find(r => r.id === id);
                    if (item) {
                        item.status = 'Review Manager';
                        item.badgeClass = 'bg-sky-50 text-sky-700 border-sky-100';
                        this.toast.message = `Plotting draf ${item.kapal} (${item.id}) berhasil diajukan ke Crewing Manager!`;
                        this.toast.show = true;
                        setTimeout(() => { this.toast.show = false; }, 4000);
                    }
                },
                openCreateModal() {
                    this.crewSearchQuery = '';
                    this.showSuggestions = false;
                    this.suggestionList = [];
                    this.highlightedIndex = -1;
                    this.form = {
                        id: null,
                        isEdit: false,
                        editMode: 'tambah',
                        kapal: 'MV Samudra Raya',
                        pelabuhan: 'Pelabuhan Tanjung Priok',
                        tanggal: '2026-11-28',
                        durasi: '3 Bulan',
                        alasan: '',
                        catatan: '',
                        crews: [
                            { posisi: 'Nahkoda', nama: '', diganti: false, kruPengganti: '', alasan: '' }
                        ],
                        replaceCrews: []
                    };
                    this.showModal = true;
                    this.$nextTick(() => {
                        if (this.$refs.crewSearchInput) this.$refs.crewSearchInput.focus();
                    });
                },
                openEditModal(roster) {
                    this.crewSearchQuery = '';
                    this.showSuggestions = false;
                    this.suggestionList = [];
                    this.highlightedIndex = -1;
                    const existingReplaced = (roster.crews || [])
                        .filter(c => c.diganti || (c.kruOnboard && c.kruOffboard && c.kruOnboard !== c.kruOffboard))
                        .map(c => ({
                            posisi: c.posisi || 'Able Seaman',
                            nama: c.kruOffboard || c.nama || '',
                            kruPengganti: c.kruOnboard || c.kruPengganti || '',
                            posisiPengganti: c.posisiPengganti || c.posisi || 'Able Seaman',
                            alasan: ['Cuti', 'Alasan Medis', 'Kontrak Berakhir'].includes(c.alasan) ? c.alasan : 'Kontrak Berakhir'
                        }));

                    this.form = {
                        id: roster.id,
                        isEdit: true,
                        editMode: existingReplaced.length > 0 ? 'ganti' : 'tambah',
                        kapal: roster.kapal,
                        pelabuhan: roster.pelabuhan,
                        tanggal: roster.rawDate || '2026-11-28',
                        durasi: '3 Bulan',
                        alasan: '',
                        catatan: '',
                        crews: [
                            { posisi: 'Able Seaman', nama: '', diganti: false, kruPengganti: '', posisiPengganti: 'Able Seaman', isNew: true }
                        ],
                        replaceCrews: existingReplaced.length > 0 ? existingReplaced : [
                            { posisi: 'Able Seaman', nama: '', kruPengganti: '', posisiPengganti: 'Able Seaman', alasan: 'Kontrak Berakhir' }
                        ]
                    };
                    this.showModal = true;
                    this.$nextTick(() => {
                        if (this.form.editMode === 'tambah' && this.$refs.crewSearchInputEdit) {
                            this.$refs.crewSearchInputEdit.focus();
                        }
                    });
                },
                addReplaceCrew() {
                    this.form.replaceCrews.push({
                        posisi: 'Able Seaman',
                        nama: '',
                        kruPengganti: '',
                        posisiPengganti: 'Able Seaman',
                        alasan: 'Kontrak Berakhir'
                    });
                },
                removeReplaceCrew(index) {
                    if (this.form.replaceCrews.length > 1) {
                        this.form.replaceCrews.splice(index, 1);
                    } else {
                        this.form.replaceCrews = [{
                            posisi: 'Able Seaman',
                            nama: '',
                            kruPengganti: '',
                            posisiPengganti: 'Able Seaman',
                            alasan: 'Kontrak Berakhir'
                        }];
                    }
                },
                closeModal() {
                    this.showModal = false;
                },
                addCrew() {
                    this.form.crews.push({
                        posisi: 'Able Seaman',
                        nama: '',
                        diganti: false,
                        kruPengganti: '',
                        posisiPengganti: 'Able Seaman',
                        isNew: this.form.isEdit ? true : false
                    });
                },
                removeCrew(index) {
                    if (this.form.crews.length > 1) {
                        this.form.crews.splice(index, 1);
                    } else {
                        alert('Minimal harus ada 1 kru yang didaftarkan pada jadwal kapal ini.');
                    }
                },
                addCrewPair() {
                    this.addCrew();
                },
                removeCrewPair(index) {
                    this.removeCrew(index);
                },
                submitSchedule(asDraft = false) {
                    if (!this.form.kapal || !this.form.pelabuhan || !this.form.tanggal) {
                        alert('Mohon lengkapi kapal tujuan, pelabuhan, dan tanggal estimasi.');
                        return;
                    }

                    const dateParts = this.form.tanggal.split('-');
                    const year = dateParts[0] || '2026';
                    const monthNum = dateParts[1] || '11';
                    const day = dateParts[2] || '28';
                    const monthNamesShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                    const monthNamesLong = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    const mIdx = Math.max(0, Math.min(11, parseInt(monthNum, 10) - 1));
                    const formattedDate = `${day} ${monthNamesLong[mIdx]} ${year}`;
                    const bulanKey = `${year}-${monthNum}`;
                    const bulanLabel = `${monthNamesLong[mIdx]} ${year}`;
                    const newStatus = asDraft ? 'Draf' : 'Review Manager';
                    const newBadge = asDraft ? 'bg-slate-100 text-slate-700 border-slate-200' : 'bg-sky-50 text-sky-700 border-sky-100';

                    if (this.form.isEdit && this.form.editMode === 'ganti') {
                        for (let i = 0; i < this.form.replaceCrews.length; i++) {
                            const r = this.form.replaceCrews[i];
                            if (!r.nama || r.nama.trim() === '') {
                                alert(`Mohon isi nama kru sebelumnya pada baris #${i + 1}.`);
                                return;
                            }
                            if (!r.kruPengganti || r.kruPengganti.trim() === '') {
                                alert(`Mohon isi nama kru pengganti pada baris #${i + 1}.`);
                                return;
                            }
                            if (!r.alasan || r.alasan.trim() === '') {
                                alert(`Mohon pilih alasan pergantian pada baris #${i + 1}.`);
                                return;
                            }
                        }

                        const processedReplaced = this.form.replaceCrews.map(r => ({
                            posisi: r.posisi,
                            nama: r.nama.trim(),
                            diganti: true,
                            kruPengganti: r.kruPengganti.trim(),
                            posisiPengganti: r.posisiPengganti || r.posisi,
                            kruOffboard: r.nama.trim(),
                            kruOnboard: r.kruPengganti.trim(),
                            alasan: r.alasan
                        }));

                        const index = this.rosters.findIndex(r => r.id === this.form.id);
                        if (index !== -1) {
                            this.rosters[index].kapal = this.form.kapal;
                            this.rosters[index].pelabuhan = this.form.pelabuhan;
                            this.rosters[index].tanggal = formattedDate;
                            this.rosters[index].rawDate = this.form.tanggal;
                            this.rosters[index].bulan = bulanKey;
                            this.rosters[index].bulanLabel = bulanLabel;
                            this.rosters[index].durasi = '3 Bulan';
                            this.rosters[index].alasan = processedReplaced[0]?.alasan || '';
                            if (this.form.catatan && this.form.catatan.trim() !== '') {
                                this.rosters[index].catatan = this.form.catatan.trim();
                            }
                            this.rosters[index].crews = processedReplaced;
                            this.rosters[index].fullCrewList = null;
                            this.toast.message = `Pergantian kru untuk ${this.form.kapal} berhasil disimpan!`;
                        }
                        this.showModal = false;
                        this.toast.show = true;
                        setTimeout(() => { this.toast.show = false; }, 4500);
                        return;
                    }

                    /* Validasi nama kru & cek duplikasi (Create atau Edit-Tambah) */
                    const uniqueCrewNames = new Set();
                    for (let i = 0; i < this.form.crews.length; i++) {
                        const c = this.form.crews[i];
                        if (!c.nama || c.nama.trim() === '') {
                            alert(`Mohon pilih atau lengkapi nama kru #${i + 1}.`);
                            return;
                        }
                        const lowerN = c.nama.trim().toLowerCase();
                        if (uniqueCrewNames.has(lowerN)) {
                            alert(`Terdapat duplikasi nama kru: '${c.nama}'. Setiap pelaut hanya boleh didaftarkan 1 kali dalam 1 kapal.`);
                            return;
                        }
                        uniqueCrewNames.add(lowerN);
                    }

                    const processedCrews = this.form.crews.map(c => ({
                        posisi: c.posisi,
                        nama: c.nama.trim(),
                        diganti: false,
                        kruPengganti: '',
                        posisiPengganti: '',
                        kruOffboard: c.nama.trim(),
                        kruOnboard: c.nama.trim(),
                        alasan: ''
                    }));

                    if (this.form.isEdit) {
                        const index = this.rosters.findIndex(r => r.id === this.form.id);
                        if (index !== -1) {
                            this.rosters[index].kapal = this.form.kapal;
                            this.rosters[index].pelabuhan = this.form.pelabuhan;
                            this.rosters[index].tanggal = formattedDate;
                            this.rosters[index].rawDate = this.form.tanggal;
                            this.rosters[index].bulan = bulanKey;
                            this.rosters[index].bulanLabel = bulanLabel;
                            this.rosters[index].durasi = '3 Bulan';
                            if (this.form.catatan && this.form.catatan.trim() !== '') {
                                this.rosters[index].catatan = this.form.catatan.trim();
                            }
                            this.rosters[index].crews = [...(this.rosters[index].crews || []), ...processedCrews];
                            this.rosters[index].fullCrewList = null;
                            this.toast.message = `Kru baru untuk ${this.form.kapal} berhasil ditambahkan!`;
                        }
                        this.showModal = false;
                        this.toast.show = true;
                        setTimeout(() => { this.toast.show = false; }, 4500);
                        return;
                    }

                    if (false) {
                        const index = -1;
                        if (index !== -1) {
                            this.rosters[index].durasi = '3 Bulan';
                            this.rosters[index].alasan = '';
                            this.rosters[index].catatan = this.form.catatan || '';
                            this.rosters[index].crews = processedCrews;
                            if (!asDraft && this.rosters[index].status === 'Draf') {
                                this.rosters[index].status = 'Review Manager';
                                this.rosters[index].badgeClass = 'bg-sky-50 text-sky-700 border-sky-100';
                            }
                        }
                        this.toast.message = `Perubahan kru & jadwal untuk ${this.form.kapal} berhasil disimpan!`;
                    } else {
                        const newId = 'ROT-' + year + '-' + String(this.rosters.length + 1).padStart(3, '0');
                        this.rosters.unshift({
                            id: newId,
                            kapal: this.form.kapal,
                            pelabuhan: this.form.pelabuhan,
                            tanggal: formattedDate,
                            rawDate: this.form.tanggal,
                            bulan: bulanKey,
                            bulanLabel: bulanLabel,
                            durasi: this.form.durasi,
                            alasan: '',
                            catatan: this.form.catatan || '',
                            status: newStatus,
                            badgeClass: newBadge,
                            crews: processedCrews
                        });
                        this.toast.message = asDraft
                            ? 'Jadwal rotasi kru berhasil disimpan sebagai Draf!'
                            : 'Jadwal rotasi kru berhasil diajukan ke Crewing Manager!';
                    }

                    this.showModal = false;
                    this.toast.show = true;
                    setTimeout(() => { this.toast.show = false; }, 4500);
                },
                deleteRoster(id) {
                    if (confirm('Apakah Anda yakin ingin menghapus jadwal rotasi kapal ini?')) {
                        this.rosters = this.rosters.filter(r => r.id !== id);
                        this.toast.message = 'Jadwal rotasi berhasil dihapus.';
                        this.toast.show = true;
                        setTimeout(() => { this.toast.show = false; }, 3500);
                    }
                }
            };
        };
    </script>
    <main class="p-5 sm:p-7 space-y-6 w-full" x-data="staffRosterPage()">

        <!-- Toast Notification (Mengambang rapi di kanan atas, auto-hide) -->
        <div x-cloak x-show="toast.show" x-transition.opacity.duration.300ms
            class="fixed top-20 right-6 z-50 bg-[#0B1E36] text-white px-5 py-3.5 rounded-xl shadow-2xl border border-sky-400 flex items-center gap-3">
            <div class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-white">Sukses</p>
                <p class="text-[11px] text-slate-300" x-text="toast.message"></p>
            </div>
            <button @click="toast.show = false"
                class="text-slate-400 hover:text-white ml-2 text-sm leading-none">&times;</button>
        </div>

        <!-- Quick Overview Metric Cards (Pop Up Card Style Sesuai Data Kru & Dashboard) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
            <!-- Card 1: Total Plotting -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Total Plotting</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="rosters.length">10</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1"
                    x-text="totalKruCount + ' Kru Terjadwal'"></span>
            </div>

            <!-- Card 2: Draf -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-slate-700 font-bold uppercase tracking-wider block">Tersimpan di Draf</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5" x-text="countDraf">3</div>
                <span class="text-[11px] text-slate-500 font-medium block mt-1">Belum diajukan</span>
            </div>

            <!-- Card 3: Diajukan / Review -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-amber-700 font-bold uppercase tracking-wider block">Diajukan / Review</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-amber-900 mt-1.5" x-text="countDiajukan">5</div>
                <span class="text-[11px] text-amber-600 font-medium block mt-1">Manager &amp; Executive</span>
            </div>

            <!-- Card 4: Disetujui -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <span class="text-xs text-emerald-700 font-bold uppercase tracking-wider block">Disetujui</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 mt-1.5" x-text="countDisetujui">1</div>
                <span class="text-[11px] text-emerald-600 font-medium block mt-1">Siap onboard</span>
            </div>

            <!-- Card 5: Perlu Revisi -->
            <div
                class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 col-span-2 sm:col-span-1">
                <span class="text-xs text-rose-700 font-bold uppercase tracking-wider block">Perlu Revisi</span>
                <div class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-1.5" x-text="countRevisi">1</div>
                <span class="text-[11px] text-rose-500 font-medium block mt-1">Koreksi dokumen</span>
            </div>
        </div>

        <!-- STANDALONE DATA PLOTTING ROSTER CARD (KONSISTEN DENGAN DATA KRU & ARMADA KAPAL) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            <!-- Card Header: Title, Status Legend, and Buat Jadwal Rotasi -->
            <div
                class="p-5 sm:p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900"
                            x-text="
                                                                                                                                                                                                                        activeTab === 'draf' ? 'Daftar Plotting di Draf' :
                                                                                                                                                                                                                        activeTab === 'diajukan' ? 'Daftar Plotting Diajukan / Review' :
                                                                                                                                                                                                                        activeTab === 'disetujui' ? 'Daftar Plotting Disetujui' :
                                                                                                                                                                                                                        activeTab === 'revisi' ? 'Daftar Plotting Perlu Revisi' : 'Daftar Jadwal Plotting Roster'
                                                                                                                                                                                                                    ">
                        </h2>
                        <span
                            class="text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold border border-slate-200"
                            x-text="filteredRosters.length + ' Jadwal'"></span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        <span
                            x-text="filterBulan === 'semua' ? 'Menampilkan plottingan dari seluruh bulan' : 'Periode bulan: ' + (filterBulan === '2026-10' ? 'Oktober 2026' : filterBulan === '2026-11' ? 'November 2026' : filterBulan === '2026-12' ? 'Desember 2026' : 'Januari 2027')"></span>
                        <span x-show="filterKapal !== 'semua'" x-text="' &bull; Kapal: ' + filterKapal"></span>
                    </p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <!-- Tombol Buat Jadwal Rotasi Baru -->
                    <button type="button" @click="openCreateModal()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-xl shadow-sm transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Buat Jadwal Rotasi</span>
                    </button>
                </div>
            </div>

            <!-- Sub-bar: Status Tabs (Seluruh, Draf, Diajukan, Disetujui, Revisi) -->
            <div
                class="px-5 py-3 bg-slate-50/50 border-b border-slate-200/60 flex items-center gap-2 overflow-x-auto scrollbar-none">
                <!-- Tab: Seluruh Plotting -->
                <button type="button" @click="activeTab = 'semua'"
                    :class="activeTab === 'semua' ? 'bg-[#0B1E36] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Seluruh Plotting</span>
                    <span :class="activeTab === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700'"
                        class="px-1.5 py-0.5 rounded-md text-[10px] font-bold" x-text="rosters.length"></span>
                </button>

                <!-- Tab: Draf -->
                <button type="button" @click="activeTab = 'draf'"
                    :class="activeTab === 'draf' ? 'bg-[#0B1E36] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Draf</span>
                    <span
                        :class="activeTab === 'draf' ? 'bg-amber-400 text-slate-900 font-extrabold' : 'bg-amber-100 text-amber-800'"
                        class="px-1.5 py-0.5 rounded-md text-[10px] font-bold" x-text="countDraf"></span>
                </button>

                <!-- Tab: Diajukan / Review -->
                <button type="button" @click="activeTab = 'diajukan'"
                    :class="activeTab === 'diajukan' ? 'bg-[#0B1E36] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Diajukan / Review</span>
                    <span
                        :class="activeTab === 'diajukan' ? 'bg-sky-400 text-slate-900 font-extrabold' : 'bg-sky-100 text-sky-800'"
                        class="px-1.5 py-0.5 rounded-md text-[10px] font-bold" x-text="countDiajukan"></span>
                </button>

                <!-- Tab: Disetujui -->
                <button type="button" @click="activeTab = 'disetujui'"
                    :class="activeTab === 'disetujui' ? 'bg-[#0B1E36] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Disetujui</span>
                    <span
                        :class="activeTab === 'disetujui' ? 'bg-emerald-400 text-slate-900 font-extrabold' : 'bg-emerald-100 text-emerald-800'"
                        class="px-1.5 py-0.5 rounded-md text-[10px] font-bold" x-text="countDisetujui"></span>
                </button>

                <!-- Tab: Perlu Revisi -->
                <button type="button" @click="activeTab = 'revisi'"
                    :class="activeTab === 'revisi' ? 'bg-[#0B1E36] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200/80'"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-bold transition shrink-0 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Perlu Revisi</span>
                    <span
                        :class="activeTab === 'revisi' ? 'bg-rose-400 text-slate-900 font-extrabold' : 'bg-rose-100 text-rose-800'"
                        class="px-1.5 py-0.5 rounded-md text-[10px] font-bold" x-text="countRevisi"></span>
                </button>
            </div>

            <!-- Search & Filter Toolbar (Struktur & Desain 100% Konsisten dengan Data Kru & Armada Kapal) -->
            <div
                class="p-4 sm:p-5 bg-slate-50/70 border-b border-slate-200/80 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" x-model="searchQuery" placeholder="Cari kapal, nama kru, atau ID plotting..."
                        class="w-full pl-10 pr-4 py-2.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] shadow-sm font-medium text-slate-800 placeholder-slate-400">
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Filter per Bulan -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Bulan:</span>
                        <select x-model="filterBulan"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Bulan</option>
                            <option value="2026-10">Oktober 2026</option>
                            <option value="2026-11">November 2026</option>
                            <option value="2026-12">Desember 2026</option>
                            <option value="2027-01">Januari 2027</option>
                        </select>
                    </div>

                    <!-- Filter per Kapal -->
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3.5 py-2 shadow-sm">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span class="text-xs font-semibold text-slate-500 whitespace-nowrap">Kapal:</span>
                        <select x-model="filterKapal"
                            class="text-xs font-bold bg-transparent text-slate-800 focus:outline-none cursor-pointer pr-1">
                            <option value="semua">Semua Kapal</option>
                            <option value="MV Samudra Raya">MV Samudra Raya</option>
                            <option value="MV Laut Sejahtera">MV Laut Sejahtera</option>
                            <option value="MV Baruna Jaya">MV Baruna Jaya</option>
                            <option value="MV Trans Borneo">MV Trans Borneo</option>
                            <option value="MV Nusantara Satu">MV Nusantara Satu</option>
                        </select>
                    </div>

                    <!-- Reset Filter -->
                    <button type="button"
                        x-show="activeTab !== 'semua' || filterBulan !== 'semua' || filterKapal !== 'semua' || searchQuery !== ''"
                        @click="resetFilters()"
                        class="text-xs text-rose-600 hover:text-rose-800 font-bold px-2.5 py-1.5 rounded-lg hover:bg-rose-50 transition cursor-pointer flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Reset</span>
                    </button>
                </div>
            </div>

            <!-- Standalone Table Container (Curved rounded-2xl dengan subtle backdrop frame) -->
            <div class="p-4 sm:p-6 bg-slate-50/40">
                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr
                                    class="text-[10px] uppercase font-bold text-white bg-[#0B1E36] border-b border-slate-900">
                                    <th class="py-3.5 px-4">ID &amp; NAMA KAPAL</th>
                                    <th class="py-3.5 px-4">DAFTAR KRU KAPAL</th>
                                    <th class="py-3.5 px-4">PELABUHAN</th>
                                    <th class="py-3.5 px-4">TANGGAL CREW CHANGE</th>
                                    <th class="py-3.5 px-4">STATUS</th>
                                    <th class="py-3.5 px-4 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                <template x-for="item in filteredRosters" :key="item.id">
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <!-- ID & Nama Kapal -->
                                        <td class="py-4 px-4 align-middle whitespace-nowrap">
                                            <span class="text-[11px] font-mono text-slate-500 block"
                                                x-text="item.id"></span>
                                            <span class="font-bold text-slate-900 block text-xs mt-0.5"
                                                x-text="item.kapal"></span>
                                        </td>

                                        <!-- Daftar Kru Kapal (Captain, Jumlah Kru, Jumlah Diganti) -->
                                        <td class="py-4 px-4 align-middle">
                                            <div class="text-xs font-bold text-slate-900" x-text="getMasterName(item)">
                                            </div>
                                            <div
                                                class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-1.5 flex-wrap">
                                                <span>60 Kru</span>
                                                <span>&bull;</span>
                                                <span
                                                    x-text="(item.crews || []).filter(c => c.diganti || (c.kruOnboard && c.kruOffboard && c.kruOnboard !== c.kruOffboard)).length > 0 ? (item.crews.filter(c => c.diganti || (c.kruOnboard && c.kruOffboard && c.kruOnboard !== c.kruOffboard)).length) + ' Orang Diganti' : 'Tidak Ada Pergantian'"></span>
                                            </div>
                                        </td>

                                        <!-- Pelabuhan -->
                                        <td class="py-4 px-4 align-middle text-slate-700" x-text="item.pelabuhan"></td>

                                        <!-- Tanggal Crew Change -->
                                        <td class="py-4 px-4 align-middle whitespace-nowrap font-semibold text-slate-900"
                                            x-text="item.tanggal"></td>

                                        <!-- Status (Teks Biasa Tanpa Warna-Warni) -->
                                        <td class="py-4 px-4 align-middle whitespace-nowrap text-xs font-semibold text-slate-700"
                                            x-text="item.status"></td>

                                        <!-- Aksi -->
                                        <td class="py-4 px-4 align-middle text-center whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <!-- Tombol Ajukan Cepat (Khusus status Draf) -->
                                                <button type="button" x-show="item.status === 'Draf'"
                                                    @click="publishDraft(item.id)"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg transition shadow-xs cursor-pointer"
                                                    title="Ajukan plotting draf ini ke Crewing Manager">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <span>Ajukan</span>
                                                </button>

                                                <!-- Tombol Detail Plotting Roster -->
                                                <button type="button" @click="openDetailModal(item)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-[#0B1E36] bg-slate-100 hover:bg-slate-200 border border-slate-200 rounded-lg transition shadow-xs cursor-pointer"
                                                    title="Buka Rincian Detail Plotting & Aksi Edit/Hapus">
                                                    <svg class="w-3.5 h-3.5 text-slate-700" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>Detail</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredRosters.length === 0">
                                    <td colspan="6" class="py-12 text-center">
                                        <div class="max-w-xs mx-auto space-y-2">
                                            <div
                                                class="w-10 h-10 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <p class="text-xs font-bold text-slate-700">Tidak ada jadwal rotasi yang
                                                cocok
                                            </p>
                                            <p class="text-[11px] text-slate-400">Silakan sesuaikan pilihan status,
                                                bulan,
                                                kapal, atau pencarian Anda.</p>
                                            <button type="button" @click="resetFilters()"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-[#0B1E36] bg-slate-100 hover:bg-slate-200 rounded-lg transition mt-2 cursor-pointer">
                                                <span>Reset Semua Filter</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL DETAIL PLOTTING ROSTER (AKSI EDIT & HAPUS BERSAMPINGAN) -->
        <template x-teleport="body">
            <div x-cloak x-show="showDetailPlottingModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <template x-if="selectedRoster">
                    <div @click.away="closeDetailModal()"
                        class="bg-white rounded-2xl max-w-3xl w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[92vh] my-auto transition-all">
                        <!-- Header Detail Plotting -->
                        <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100 shadow-xs">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight"
                                            x-text="'Detail Plotting: ' + selectedRoster.id"></h3>
                                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full border shadow-xs"
                                            :class="selectedRoster.badgeClass" x-text="selectedRoster.status"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5"
                                        x-text="selectedRoster.kapal + ' • ' + selectedRoster.pelabuhan"></p>
                                </div>
                            </div>

                            <button @click="closeDetailModal()"
                                class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                        </div>

                        <!-- Body Detail: Scrollable Content -->
                        <div class="p-6 sm:p-8 space-y-6 overflow-y-auto">
                            <!-- Ringkasan Operasional Jadwal -->
                            <div class="bg-slate-50/80 rounded-2xl p-5 border border-slate-200 space-y-3">
                                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Informasi
                                    Operasional
                                    Rotasi</h4>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                    <div>
                                        <span class="text-slate-400 block text-[11px]">Kapal Penugasan:</span>
                                        <strong class="text-slate-900 font-bold" x-text="selectedRoster.kapal"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block text-[11px]">Pelabuhan Handover:</span>
                                        <strong class="text-slate-900 font-bold" x-text="selectedRoster.pelabuhan"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block text-[11px]">Tanggal Handover:</span>
                                        <strong class="text-slate-900 font-bold" x-text="selectedRoster.tanggal"></strong>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block text-[11px]">Durasi Kontrak:</span>
                                        <span class="font-bold text-sky-800"
                                            x-text="selectedRoster.durasi || '3 Bulan (Standar)'"></span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block text-[11px]">Status Usulan:</span>
                                        <span class="font-bold"
                                            :class="selectedRoster.status === 'Disetujui' ? 'text-emerald-700' : (selectedRoster.status === 'Draf' ? 'text-slate-700' : 'text-amber-700')"
                                            x-text="selectedRoster.status"></span>
                                    </div>
                                </div>
                                <template x-if="selectedRoster.catatan">
                                    <div class="pt-2 border-t border-slate-200/60 text-xs">
                                        <span class="text-slate-400 block text-[11px]">Catatan / Instruksi:</span>
                                        <p class="text-slate-600 italic text-[11px] mt-0.5" x-text="selectedRoster.catatan">
                                        </p>
                                    </div>
                                </template>
                            </div>

                            <!-- Tabel Seluruh Daftar Kru Kapal (Diganti & Tetap Onboard) -->
                            <div class="space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                                        Daftar Kru Kapal (Rotasi &amp; Tetap Onboard)
                                    </h4>
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <button type="button" @click="detailCrewFilter = 'semua'"
                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer"
                                            :class="detailCrewFilter === 'semua' ? 'bg-[#0B1E36] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                                            Semua (<span x-text="detailAllCrews.length"></span>)
                                        </button>
                                        <button type="button" @click="detailCrewFilter = 'diganti'"
                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer"
                                            :class="detailCrewFilter === 'diganti' ? 'bg-[#0B1E36] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                                            Diganti (<span x-text="detailReplacedCount"></span>)
                                        </button>
                                        <button type="button" @click="detailCrewFilter = 'stay'"
                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition cursor-pointer"
                                            :class="detailCrewFilter === 'stay' ? 'bg-[#0B1E36] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                                            Tetap Onboard (<span x-text="detailStayCount"></span>)
                                        </button>
                                    </div>
                                </div>

                                <!-- Pencarian cepat di detail kru -->
                                <div class="relative">
                                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input type="text" x-model="detailCrewSearch"
                                        placeholder="Cari nama kru atau jabatan di kapal ini..."
                                        class="w-full pl-9 pr-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] text-slate-800 placeholder-slate-400">
                                </div>

                                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs">
                                    <div class="max-h-72 overflow-y-auto">
                                        <table class="w-full text-left border-collapse text-xs">
                                            <thead
                                                class="bg-[#0B1E36] text-white text-[10px] font-bold uppercase tracking-wider sticky top-0 z-10">
                                                <tr>
                                                    <th class="py-2.5 px-3 text-center w-10">No</th>
                                                    <th class="py-2.5 px-3.5">Posisi / Jabatan</th>
                                                    <th class="py-2.5 px-3.5">Kru Turun (Offboard)</th>
                                                    <th class="py-2.5 px-3.5">Kru Onboard / Pengganti</th>
                                                    <th class="py-2.5 px-3.5 text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100 bg-white">
                                                <template x-for="crew in filteredDetailCrews" :key="crew.no">
                                                    <tr class="hover:bg-slate-50/60 transition">
                                                        <td class="py-2.5 px-3 text-center text-slate-400 font-semibold"
                                                            x-text="crew.no"></td>
                                                        <td class="py-2.5 px-3.5 font-bold text-slate-900"
                                                            x-text="crew.posisi"></td>
                                                        <td class="py-2.5 px-3.5 text-slate-600" x-text="crew.kruOffboard">
                                                        </td>
                                                        <td class="py-2.5 px-3.5 font-semibold">
                                                            <template x-if="crew.isReplaced">
                                                                <span
                                                                    class="inline-flex items-center gap-1 text-emerald-700 font-bold">
                                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                                        stroke="currentColor" stroke-width="2.5">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                                                    </svg>
                                                                    <span x-text="crew.kruOnboard"></span>
                                                                </span>
                                                            </template>
                                                            <template x-if="!crew.isReplaced">
                                                                <span class="text-slate-800"
                                                                    x-text="crew.kruOnboard"></span>
                                                            </template>
                                                        </td>
                                                        <td class="py-2.5 px-3.5 text-center whitespace-nowrap text-xs font-semibold"
                                                            :class="crew.isReplaced ? 'text-amber-700' : 'text-slate-600'"
                                                            x-text="crew.statusText"></td>
                                                    </tr>
                                                </template>
                                                <template x-if="filteredDetailCrews.length === 0">
                                                    <tr>
                                                        <td colspan="5" class="py-6 text-center text-slate-400 text-xs">
                                                            Tidak ada kru yang cocok dengan pencarian.
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Detail Plotting: Hapus & Edit Bersampingan (Tanpa Tombol Tutup) -->
                        <div
                            class="px-6 sm:px-8 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5 shrink-0">
                            <!-- Tombol Ajukan (Khusus Draf) -->
                            <template x-if="selectedRoster.status === 'Draf'">
                                <button type="button"
                                    @click="const r = selectedRoster; closeDetailModal(); publishDraft(r.id)"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-emerald-700 bg-white hover:bg-emerald-50 border border-emerald-200 rounded-xl transition cursor-pointer shadow-xs mr-auto">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Ajukan ke Manager</span>
                                </button>
                            </template>

                            <!-- Tombol Hapus Plotting -->
                            <button type="button" @click="const r = selectedRoster; closeDetailModal(); deleteRoster(r.id)"
                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs font-bold text-rose-700 bg-white hover:bg-rose-50 border border-rose-200 rounded-xl transition cursor-pointer shadow-xs"
                                title="Hapus Jadwal Rotasi">
                                <svg class="w-3.5 h-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Hapus Plotting</span>
                            </button>

                            <!-- Tombol Edit Plotting -->
                            <button type="button" @click="const r = selectedRoster; closeDetailModal(); openEditModal(r)"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl transition cursor-pointer shadow-sm"
                                title="Edit Plotting Rotasi">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span>Edit Plotting</span>
                            </button>
                        </div>
                    </div>
            </div>
        </template>

        <!-- MODAL FORM: BUAT / EDIT JADWAL ROTASI MULTI-KRU -->
        <template x-teleport="body">
            <div x-cloak x-show="showModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <!-- Modal Card Container -->
                <div @click.away="closeModal()"
                    class="bg-white rounded-2xl max-w-3xl sm:max-w-[800px] w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[92vh] my-auto transition-all">
                    <!-- Modal Header -->
                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight"
                                x-text="form.isEdit ? 'Edit Jadwal & Penetapan Pergantian Kru (' + form.kapal + ')' : 'Buat Jadwal Rotasi & Plotting Kru'">
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5"
                                x-text="form.isEdit ? 'Semua nama kru sebelumnya dimuat. Tentukan kru mana yang akan diganti.' : 'Daftarkan nama-nama kru kapal yang ditugaskan pada jadwal rotasi ini.'">
                            </p>
                        </div>
                        <button @click="closeModal()"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <!-- Modal Body (Scrollable Form Fields) -->
                    <div class="p-7 sm:p-8 overflow-y-auto space-y-6 text-xs sm:text-sm text-slate-700">

                        <!-- Section 1: Kapal & Rincian Pelabuhan Pergantian -->
                        <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-xs">
                            <div class="flex items-center gap-2.5 pb-3 mb-4 border-b border-slate-200">
                                <div
                                    class="w-8 h-8 rounded-xl bg-slate-200/80 text-[#0B1E36] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">
                                        Informasi
                                        Armada & Lokasi Pergantian</h4>
                                    <p class="text-[11px] text-slate-500">Tentukan kapal, pelabuhan pergantian kru,
                                        dan
                                        estimasi waktu penugasan.</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                                <div>
                                    <label class="block font-bold text-slate-800 mb-1.5 text-xs">Kapal Tujuan <span
                                            class="text-rose-500">*</span></label>
                                    <select x-model="form.kapal"
                                        class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm font-medium text-slate-800">
                                        <option value="MV Samudra Raya">MV Samudra Raya (Container)</option>
                                        <option value="MV Baruna Jaya">MV Baruna Jaya (Offshore Supply)</option>
                                        <option value="MV Laut Sejahtera">MV Laut Sejahtera (Bulk Carrier)</option>
                                        <option value="MV Trans Borneo">MV Trans Borneo (Oil Tanker)</option>
                                        <option value="MV Nusantara Satu">MV Nusantara Satu (General Cargo)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-800 mb-1.5 text-xs">Pelabuhan Pergantian
                                        <span class="text-rose-500">*</span></label>
                                    <select x-model="form.pelabuhan"
                                        class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm font-medium text-slate-800">
                                        <option value="Pelabuhan Tanjung Priok">Pelabuhan Tanjung Priok</option>
                                        <option value="Pelabuhan Kalimantan">Pelabuhan Kalimantan</option>
                                        <option value="Pelabuhan Banyuwangi">Pelabuhan Banyuwangi</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-800 mb-1.5 text-xs">Tanggal Crew Change
                                        <span class="text-rose-500">*</span></label>
                                    <input type="date" x-model="form.tanggal"
                                        class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm font-medium text-slate-800">
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: FORM BARU VS FORM EDIT -->

                        <!-- KONDISI A: JIKA FORM BARU (!form.isEdit) -> Pure nama & jabatan saja diambil dari Data Kru -->
                        <div x-show="!form.isEdit"
                            class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                            <div
                                class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-200">
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="w-8 h-8 rounded-xl bg-slate-200/80 text-[#0B1E36] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">
                                            Daftar
                                            Kru Kapal</h4>
                                        <p class="text-[11px] text-slate-500">Cari atau ketik nama kru dari master
                                            data kru,
                                            lalu klik nama atau tekan Enter untuk menambahkan.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Input Cari & Tambah Kru Pelaut dengan Autocomplete Rekomendasi Data Kru -->
                            <div class="relative" @click.away="showSuggestions = false">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Cari &amp; Tambah Kru Pelaut
                                </label>
                                <div class="relative flex items-center">
                                    <div class="absolute left-3.5 text-slate-400 pointer-events-none">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" x-ref="crewSearchInput" x-model="crewSearchQuery"
                                        @input="filterCrewSuggestions()"
                                        @focus="if ((crewSearchQuery || '').trim().length > 0) { filterCrewSuggestions(); showSuggestions = true; } else { showSuggestions = false; suggestionList = []; }"
                                        @keydown.enter.prevent="handleSearchEnter()"
                                        @keydown.arrow-down.prevent="highlightNext()"
                                        @keydown.arrow-up.prevent="highlightPrev()"
                                        @keydown.escape="showSuggestions = false"
                                        placeholder="Ketik nama kru (contoh: Rizky, Hendra, Agus)..."
                                        class="w-full text-xs sm:text-sm py-2.5 pl-10 pr-24 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] focus:border-[#0B1E36] transition font-medium text-slate-900 placeholder:text-slate-400 shadow-xs">
                                    <button type="button" @click="handleSearchEnter()"
                                        class="absolute right-1.5 px-3.5 py-1.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-lg transition cursor-pointer shadow-xs">
                                        Tambah
                                    </button>
                                </div>

                                <!-- Rekomendasi List Autocomplete Dropdown -->
                                <div x-cloak x-show="showSuggestions && suggestionList.length > 0"
                                    x-transition.origin.top.duration.150ms
                                    class="absolute left-0 right-0 z-50 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl max-h-56 overflow-y-auto divide-y divide-slate-100">
                                    <div
                                        class="px-3.5 py-1.5 bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500 flex justify-between items-center">
                                        <span>Rekomendasi Data Kru (<span x-text="suggestionList.length"></span>)</span>
                                        <span class="text-[9px] text-slate-400">Klik nama atau gunakan panah &amp;
                                            Enter</span>
                                    </div>
                                    <template x-for="(item, idx) in suggestionList" :key="item.nama">
                                        <div @click="addCrewFromSuggestion(item)" @mouseenter="highlightedIndex = idx"
                                            class="px-4 py-2.5 hover:bg-sky-50 flex items-center justify-between transition cursor-pointer"
                                            :class="highlightedIndex === idx ? 'bg-sky-50' : ''">
                                            <div class="flex items-center gap-2.5">
                                                <div
                                                    class="w-7 h-7 rounded-full bg-slate-100 text-[#0B1E36] flex items-center justify-center text-xs font-bold shrink-0">
                                                    <span x-text="item.nama.substring(0, 1)"></span>
                                                </div>
                                                <div>
                                                    <span class="text-xs font-bold text-slate-900 block"
                                                        x-text="item.nama"></span>
                                                    <span class="text-[11px] text-slate-500 font-medium"
                                                        x-text="item.posisi"></span>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                                    :class="item.status === 'Onboard' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'"
                                                    x-text="item.status"></span>
                                                <span class="text-xs text-sky-600 font-semibold">+ Pilih</span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Tabel Kru Kapal -->
                            <div class="overflow-hidden border border-slate-200 rounded-xl bg-white shadow-xs">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr
                                            class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                            <th class="py-2.5 px-3.5 w-12 text-center">No</th>
                                            <th class="py-2.5 px-3.5">Nama Kru Pelaut</th>
                                            <th class="py-2.5 px-3.5 w-52">Jabatan / Posisi</th>
                                            <th class="py-2.5 px-3.5 w-16 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs text-slate-800">
                                        <template x-for="(crew, index) in form.crews" :key="index">
                                            <tr class="hover:bg-slate-50/60 transition">
                                                <td class="py-2.5 px-3.5 text-center text-slate-400 font-semibold"
                                                    x-text="index + 1"></td>
                                                <td class="py-2.5 px-3.5">
                                                    <input type="text" x-model="crew.nama" placeholder="Nama pelaut..."
                                                        class="w-full py-1.5 px-2 text-xs font-semibold text-slate-900 bg-transparent border border-transparent hover:border-slate-300 focus:border-[#0B1E36] focus:bg-white rounded-lg focus:outline-none transition"
                                                        required>
                                                </td>
                                                <td class="py-2.5 px-3.5">
                                                    <select x-model="crew.posisi"
                                                        class="w-full py-1.5 px-2 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-[#0B1E36] cursor-pointer">
                                                        <option value="Nahkoda">Nahkoda</option>
                                                        <option value="Chief Officer">Chief Officer</option>
                                                        <option value="Second Officer">Second Officer</option>
                                                        <option value="Chief Engineer">Chief Engineer</option>
                                                        <option value="Second Engineer">Second Engineer</option>
                                                        <option value="Third Engineer">Third Engineer</option>
                                                        <option value="Bosun">Bosun</option>
                                                        <option value="Able Seaman">Able Seaman</option>
                                                        <option value="Oiler">Oiler</option>
                                                        <option value="Chef">Chef</option>
                                                        <option value="Mess Man">Mess Man</option>
                                                        <option value="Cadet Deck">Cadet Deck</option>
                                                        <option value="Cadet Engine">Cadet Engine</option>
                                                    </select>
                                                </td>
                                                <td class="py-2.5 px-3.5 text-center">
                                                    <button type="button" @click="removeCrew(index)"
                                                        class="p-1 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer"
                                                        title="Hapus baris">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr x-show="form.crews.length === 0">
                                            <td colspan="4" class="py-6 text-center text-slate-400 text-xs italic">
                                                Belum ada kru. Ketik nama kru di kolom pencarian di atas untuk
                                                menambahkan.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- KONDISI B: JIKA MODE EDIT (form.isEdit) -> Pilihan Tambah Kru atau Ganti Kru (Bersih Tanpa Warna Kuning) -->
                        <div x-show="form.isEdit"
                            class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-xs space-y-4">
                            <div
                                class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200">
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="w-8 h-8 rounded-xl bg-slate-200/80 text-[#0B1E36] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">
                                            Perubahan Kru Kapal
                                        </h4>
                                        <p class="text-[11px] text-slate-500">Pilih apakah ingin menambah kru baru atau
                                            mengganti kru yang sedang onboard.</p>
                                    </div>
                                </div>

                                <!-- Dropdown Pilihan Jenis Edit: Tambah Kru / Ganti Kru -->
                                <div class="flex items-center gap-2 shrink-0">
                                    <label class="text-xs font-bold text-slate-700 whitespace-nowrap">Jenis Edit:</label>
                                    <select x-model="form.editMode"
                                        class="text-xs font-bold py-2 px-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] text-slate-900 shadow-xs cursor-pointer">
                                        <option value="tambah">Tambah Kru</option>
                                        <option value="ganti">Ganti Kru</option>
                                    </select>
                                </div>
                            </div>

                            <!-- SUB-MODE 1: TAMBAH KRU (Form sama persis seperti Buat Plotting Baru: Nama & Jabatan saja) -->
                            <div x-show="form.editMode === 'tambah'" class="space-y-4">
                                <label class="block text-xs font-bold text-slate-700">
                                    Cari &amp; Tambah Kru Pelaut
                                </label>

                                <div class="relative" @click.away="showSuggestions = false">
                                    <div class="relative flex items-center">
                                        <div class="absolute left-3.5 text-slate-400 pointer-events-none">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                        </div>
                                        <input type="text" x-ref="crewSearchInputEdit" x-model="crewSearchQuery"
                                            @input="filterCrewSuggestions()"
                                            @focus="if ((crewSearchQuery || '').trim().length > 0) { filterCrewSuggestions(); showSuggestions = true; } else { showSuggestions = false; suggestionList = []; }"
                                            @keydown.enter.prevent="handleSearchEnter()"
                                            @keydown.arrow-down.prevent="highlightNext()"
                                            @keydown.arrow-up.prevent="highlightPrev()"
                                            @keydown.escape="showSuggestions = false"
                                            placeholder="Ketik nama kru (contoh: Rizky, Hendra, Agus)..."
                                            class="w-full text-xs sm:text-sm py-2.5 pl-10 pr-24 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] focus:border-[#0B1E36] transition font-medium text-slate-900 placeholder:text-slate-400 shadow-xs">
                                        <button type="button" @click="handleSearchEnter()"
                                            class="absolute right-1.5 px-3.5 py-1.5 bg-[#0B1E36] hover:bg-[#162f52] text-white text-xs font-bold rounded-lg transition cursor-pointer shadow-xs">
                                            Tambah
                                        </button>
                                    </div>

                                    <!-- Rekomendasi List Autocomplete Dropdown -->
                                    <div x-cloak x-show="showSuggestions && suggestionList.length > 0"
                                        x-transition.origin.top.duration.150ms
                                        class="absolute left-0 right-0 z-50 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl max-h-56 overflow-y-auto divide-y divide-slate-100">
                                        <div
                                            class="px-3.5 py-1.5 bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500 flex justify-between items-center">
                                            <span>Rekomendasi Data Kru (<span x-text="suggestionList.length"></span>)</span>
                                            <span class="text-[9px] text-slate-400">Klik nama atau gunakan panah &amp;
                                                Enter</span>
                                        </div>
                                        <template x-for="(item, idx) in suggestionList" :key="item.nama">
                                            <div @click="addCrewFromSuggestion(item)" @mouseenter="highlightedIndex = idx"
                                                class="px-4 py-2.5 hover:bg-sky-50 flex items-center justify-between transition cursor-pointer"
                                                :class="highlightedIndex === idx ? 'bg-sky-50' : ''">
                                                <div class="flex items-center gap-2.5">
                                                    <div
                                                        class="w-7 h-7 rounded-full bg-slate-100 text-[#0B1E36] flex items-center justify-center text-xs font-bold shrink-0">
                                                        <span x-text="item.nama.substring(0, 1)"></span>
                                                    </div>
                                                    <div>
                                                        <span class="text-xs font-bold text-slate-900 block"
                                                            x-text="item.nama"></span>
                                                        <span class="text-[11px] text-slate-500 font-medium"
                                                            x-text="item.posisi"></span>
                                                    </div>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                                        :class="item.status === 'Onboard' ? 'bg-slate-100 text-slate-700 border border-slate-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200'"
                                                        x-text="item.status"></span>
                                                    <span class="text-xs text-sky-600 font-semibold">+ Pilih</span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Tabel Kru Tambahan (Sama Persis dengan Form Tambah Plotting) -->
                                <div class="overflow-hidden border border-slate-200 rounded-xl bg-white shadow-xs">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr
                                                class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                                <th class="py-2.5 px-3.5 w-12 text-center">No</th>
                                                <th class="py-2.5 px-3.5">Nama Kru Pelaut</th>
                                                <th class="py-2.5 px-3.5 w-52">Jabatan / Posisi</th>
                                                <th class="py-2.5 px-3.5 w-16 text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-xs text-slate-800">
                                            <template x-for="(crew, index) in form.crews" :key="index">
                                                <tr class="hover:bg-slate-50/60 transition">
                                                    <td class="py-2.5 px-3.5 text-center text-slate-400 font-semibold"
                                                        x-text="index + 1"></td>
                                                    <td class="py-2.5 px-3.5">
                                                        <input type="text" x-model="crew.nama" @input="syncCrewPosisi(crew)"
                                                            placeholder="Nama pelaut..."
                                                            class="w-full py-1.5 px-2 text-xs font-semibold text-slate-900 bg-transparent border border-transparent hover:border-slate-300 focus:border-[#0B1E36] focus:bg-white rounded-lg focus:outline-none transition">
                                                    </td>
                                                    <td class="py-2.5 px-3.5">
                                                        <select x-model="crew.posisi"
                                                            class="w-full py-1.5 px-2 text-xs font-semibold text-slate-800 bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-[#0B1E36] cursor-pointer">
                                                            <option value="Nahkoda">Nahkoda</option>
                                                            <option value="Chief Officer">Chief Officer</option>
                                                            <option value="Second Officer">Second Officer</option>
                                                            <option value="Chief Engineer">Chief Engineer</option>
                                                            <option value="Second Engineer">Second Engineer</option>
                                                            <option value="Third Engineer">Third Engineer</option>
                                                            <option value="Bosun">Bosun</option>
                                                            <option value="Able Seaman">Able Seaman</option>
                                                            <option value="Oiler">Oiler</option>
                                                            <option value="Chef">Chef</option>
                                                            <option value="Mess Man">Mess Man</option>
                                                            <option value="Cadet Deck">Cadet Deck</option>
                                                            <option value="Cadet Engine">Cadet Engine</option>
                                                        </select>
                                                    </td>
                                                    <td class="py-2.5 px-3.5 text-center">
                                                        <button type="button" @click="removeCrew(index)"
                                                            class="p-1 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer"
                                                            title="Hapus baris">
                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- SUB-MODE 2: GANTI KRU (Kru Onboard Sebelumnya -> Panah -> Kru Pengganti Onboard + Alasan, Tanpa Warna Kuning) -->
                            <div x-show="form.editMode === 'ganti'" class="space-y-3.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-slate-700">Daftar Pergantian Kru</span>
                                    <button type="button" @click="addReplaceCrew()"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl border border-slate-300 transition shadow-xs cursor-pointer whitespace-nowrap shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>Tambah Pergantian</span>
                                    </button>
                                </div>

                                <template x-for="(rep, rIdx) in form.replaceCrews" :key="rIdx">
                                    <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-xs space-y-3.5">
                                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                                            <span class="text-xs font-bold text-slate-700"
                                                x-text="'Pergantian Kru #' + (rIdx + 1)"></span>
                                            <button type="button" x-show="form.replaceCrews.length > 1"
                                                @click="removeReplaceCrew(rIdx)"
                                                class="p-1 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer"
                                                title="Hapus baris pergantian">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Baris: Kru Sebelumnya (Onboard) -> Panah -> Kru Pengganti (Sekarang Onboard) -->
                                        <div class="grid grid-cols-1 sm:grid-cols-11 gap-3 items-center">
                                            <!-- Kru Sebelumnya (Onboard / Turun) -->
                                            <div
                                                class="sm:col-span-5 p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                                                <span
                                                    class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                                    Kru Sebelumnya (Onboard)
                                                </span>
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Nama
                                                        Kru <span class="text-rose-500">*</span></label>
                                                    <input type="text" list="crewMasterDatalist" x-model="rep.nama"
                                                        @input="syncCrewPosisi(rep)"
                                                        placeholder="Ketik nama kru sebelumnya..."
                                                        class="w-full text-xs p-2.5 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-900">
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[11px] font-semibold text-slate-700 mb-1">Jabatan
                                                        <span class="text-rose-500">*</span></label>
                                                    <select x-model="rep.posisi"
                                                        class="w-full text-xs p-2.5 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800 cursor-pointer">
                                                        <option value="Nahkoda">Nahkoda</option>
                                                        <option value="Chief Officer">Chief Officer</option>
                                                        <option value="Second Officer">Second Officer</option>
                                                        <option value="Chief Engineer">Chief Engineer</option>
                                                        <option value="Second Engineer">Second Engineer</option>
                                                        <option value="Third Engineer">Third Engineer</option>
                                                        <option value="Bosun">Bosun</option>
                                                        <option value="Able Seaman">Able Seaman</option>
                                                        <option value="Oiler">Oiler</option>
                                                        <option value="Chef">Chef</option>
                                                        <option value="Mess Man">Mess Man</option>
                                                        <option value="Cadet Deck">Cadet Deck</option>
                                                        <option value="Cadet Engine">Cadet Engine</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Panah -->
                                            <div class="sm:col-span-1 flex items-center justify-center py-1">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                                                    <svg class="w-4 h-4 hidden sm:block" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                    </svg>
                                                    <svg class="w-4 h-4 sm:hidden" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                                    </svg>
                                                </div>
                                            </div>

                                            <!-- Kru Pengganti (Sekarang Onboard) -->
                                            <div
                                                class="sm:col-span-5 p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                                                <span
                                                    class="block text-[10px] font-bold uppercase tracking-wider text-slate-700">
                                                    Kru Pengganti (Sekarang Onboard)
                                                </span>
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Nama
                                                        Kru Pengganti <span class="text-rose-500">*</span></label>
                                                    <input type="text" list="crewMasterDatalist" x-model="rep.kruPengganti"
                                                        @input="syncPenggantiPosisi(rep)"
                                                        placeholder="Ketik nama kru pengganti..."
                                                        class="w-full text-xs p-2.5 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-900">
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[11px] font-semibold text-slate-700 mb-1">Jabatan
                                                        <span class="text-rose-500">*</span></label>
                                                    <select x-model="rep.posisiPengganti"
                                                        class="w-full text-xs p-2.5 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800 cursor-pointer">
                                                        <option value="Nahkoda">Nahkoda</option>
                                                        <option value="Chief Officer">Chief Officer</option>
                                                        <option value="Second Officer">Second Officer</option>
                                                        <option value="Chief Engineer">Chief Engineer</option>
                                                        <option value="Second Engineer">Second Engineer</option>
                                                        <option value="Third Engineer">Third Engineer</option>
                                                        <option value="Bosun">Bosun</option>
                                                        <option value="Able Seaman">Able Seaman</option>
                                                        <option value="Oiler">Oiler</option>
                                                        <option value="Chef">Chef</option>
                                                        <option value="Mess Man">Mess Man</option>
                                                        <option value="Cadet Deck">Cadet Deck</option>
                                                        <option value="Cadet Engine">Cadet Engine</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Alasan Pergantian -->
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                                Alasan Pergantian <span class="text-rose-500">*</span>
                                            </label>
                                            <select x-model="rep.alasan"
                                                class="w-full text-xs p-2.5 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-semibold text-slate-800 cursor-pointer">
                                                <option value="Cuti">Cuti</option>
                                                <option value="Alasan Medis">Alasan Medis</option>
                                                <option value="Kontrak Berakhir">Kontrak Berakhir</option>
                                            </select>
                                        </div>
                                    </div>
                                </template>
                            </div>

                        </div>

                        <!-- SECTION 4: CATATAN (OPSIONAL, SELALU KOSONGAN TANPA DEFAULT) -->
                        <div class="bg-slate-50/80 border border-slate-200 rounded-2xl p-5 shadow-xs space-y-3">
                            <div class="flex items-center gap-2.5 pb-2.5 border-b border-slate-200">
                                <div
                                    class="w-8 h-8 rounded-xl bg-slate-200/80 text-[#0B1E36] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">
                                        Catatan</h4>
                                    <p class="text-[11px] text-slate-500">Opsional / dapat dikosongkan jika tidak
                                        ada
                                        catatan khusus.</p>
                                </div>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800 mb-1.5 text-xs">Catatan</label>
                                <textarea x-model="form.catatan" rows="2"
                                    placeholder="Tuliskan catatan di sini jika ada (opsional)..."
                                    class="w-full text-xs sm:text-sm p-3 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] transition shadow-sm font-medium text-slate-800"></textarea>
                            </div>
                        </div>


                    </div>

                    <!-- Modal Footer Buttons -->
                    <div
                        class="px-7 sm:px-8 py-4.5 bg-slate-50 border-t border-slate-200/80 flex items-center justify-end gap-3 shrink-0">
                        <div class="flex items-center gap-2.5">
                            <button type="button" @click="closeModal()"
                                class="px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-200/70 rounded-xl transition cursor-pointer">
                                Batal
                            </button>
                            <button type="button" x-show="!form.isEdit" @click="submitSchedule(true)"
                                class="px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-xl transition shadow-sm cursor-pointer">
                                Simpan Draf
                            </button>
                            <button type="button" @click="submitSchedule(false)"
                                class="inline-flex items-center gap-2 px-6 py-2.5 text-xs sm:text-sm font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl transition shadow-sm cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span x-text="form.isEdit ? 'Simpan Perubahan Rotasi' : 'Ajukan ke Manager'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        <!-- MODAL POPUP: DETAIL FORMASI LENGKAP 60 AWAK KAPAL (CREW LIST) -->
        <template x-teleport="body">
            <div x-cloak x-show="showCrewListModal"
                class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
                style="display: none;">
                <div @click.outside="showCrewListModal = false"
                    class="bg-white rounded-3xl max-w-4xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[90vh]">
                    <!-- Modal Header -->
                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight"
                                    x-text="'Daftar Awak Kapal (Crew List) — ' + (selectedRosterForCrewList ? selectedRosterForCrewList.kapal : '')">
                                </h3>
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    60 Kru Aktif Onboard
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Formasi lengkap Safe Manning bersertifikat STCW &amp; MLC 2006 yang bertugas di atas
                                kapal.
                            </p>
                        </div>
                        <button @click="showCrewListModal = false"
                            class="text-slate-400 hover:text-slate-700 text-xl font-bold p-1 rounded-lg hover:bg-slate-100 transition cursor-pointer leading-none">&times;</button>
                    </div>

                    <!-- Sub-bar: Search & Departemen Filter -->
                    <div
                        class="p-4 sm:p-5 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shrink-0">
                        <!-- Search Input -->
                        <div class="relative flex-1 max-w-md">
                            <input type="text" x-model="crewListSearch"
                                placeholder="Cari nama kru, jabatan, atau buku pelaut..."
                                class="w-full text-xs pl-9 pr-4 py-2 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0B1E36] font-medium text-slate-800 shadow-sm">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        <!-- Departemen Filter Pills -->
                        <div class="flex items-center gap-1.5 overflow-x-auto text-xs font-semibold">
                            <button type="button" @click="crewListDept = 'semua'"
                                class="px-3 py-1.5 rounded-lg transition cursor-pointer"
                                :class="crewListDept === 'semua' ? 'bg-[#0B1E36] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'">
                                Semua (60)
                            </button>
                            <button type="button" @click="crewListDept = 'deck'"
                                class="px-3 py-1.5 rounded-lg transition cursor-pointer"
                                :class="crewListDept === 'deck' ? 'bg-[#0B1E36] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'">
                                Deck Dept (25)
                            </button>
                            <button type="button" @click="crewListDept = 'engine'"
                                class="px-3 py-1.5 rounded-lg transition cursor-pointer"
                                :class="crewListDept === 'engine' ? 'bg-[#0B1E36] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'">
                                Engine Dept (28)
                            </button>
                            <button type="button" @click="crewListDept = 'catering'"
                                class="px-3 py-1.5 rounded-lg transition cursor-pointer"
                                :class="crewListDept === 'catering' ? 'bg-[#0B1E36] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'">
                                Catering / Stewards (7)
                            </button>
                        </div>
                    </div>

                    <!-- Table Content: 60 Kru Lengkap (Scrollable) -->
                    <div class="p-6 overflow-y-auto flex-1 text-xs">
                        <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-xs">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="text-[10px] uppercase font-bold text-white bg-[#0B1E36] border-b border-slate-900">
                                        <th class="py-3 px-3 text-center w-12">NO</th>
                                        <th class="py-3 px-4">JABATAN KAPAL</th>
                                        <th class="py-3 px-4">NAMA LENGKAP PELAUT</th>
                                        <th class="py-3 px-4">BUKU PELAUT (SEAMAN BOOK)</th>
                                        <th class="py-3 px-4">STATUS KESEHATAN (MCU)</th>
                                        <th class="py-3 px-4 text-center">STATUS PENUGASAN</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 font-medium">
                                    <template x-for="c in modalCrewList" :key="c.no">
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="py-2.5 px-3 text-center text-slate-500 font-bold" x-text="c.no"></td>
                                            <td class="py-2.5 px-4 font-bold text-slate-900" x-text="c.posisi"></td>
                                            <td class="py-2.5 px-4 text-slate-800 font-semibold" x-text="c.nama">
                                            </td>
                                            <td class="py-2.5 px-4 font-mono text-slate-600" x-text="c.seamanBook">
                                            </td>
                                            <td class="py-2.5 px-4">
                                                <span
                                                    class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    <span x-text="c.mcu"></span>
                                                </span>
                                            </td>
                                            <td class="py-2.5 px-4 text-center">
                                                <span
                                                    class="inline-block text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                                                    Onboard
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div
                        class="px-6 sm:px-8 py-4 bg-white border-t border-slate-100 flex items-center justify-between shrink-0">
                        <span class="text-xs text-slate-500 font-medium">
                            Menampilkan <strong class="text-slate-900" x-text="modalCrewList.length"></strong> dari
                            60 kru
                            terdaftar
                        </span>
                        <button type="button" @click="showCrewListModal = false"
                            class="px-5 py-2 text-xs font-bold text-white bg-[#0B1E36] hover:bg-[#162f52] rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>

    </main>
@endsection
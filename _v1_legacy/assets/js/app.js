/**
 * SiJadwal Pro - Enterprise Academic Scheduling & SIAKAD Integrator
 * Core Application Engine
 */

// Application State
const state = {
    sourceWb: null,
    templateWb: null,
    sourceFileName: 'jadwal semeter ganjil 2026-2027.xlsx',
    templateFileName: 'template_import_kelas.xlsx',
    activeTab: 'TREM', // 'TREM', 'RPL', 'BD', 'MRI'
    activeView: 'dashboard', // 'dashboard', 'table', 'matrix', 'conflicts', 'settings'
    parsedData: [],
    filteredData: [],
    selectedIds: new Set(),
    conflicts: [],
    templateRefs: {
        mk: [],
        dosen: [],
        ruang: [],
        slot: [],
        sistem: [],
        kelas: []
    },
    filter: {
        search: '',
        status: 'all',
        semester: 'all',
        hari: 'all'
    },
    drawerItem: null
};

// Known Dosen Aliases & Misspellings Dictionary
const DOSEN_ALIASES = {
    'masrajudin': '0419067303',
    'masrajuddin': '0419067303',
    'khairul falah': '011',
    'hairul falah': '011',
    'imam prasojo': '048',
    'imam prasodjo': '048',
    'marya ulfah': '21941026004',
    'fadlinatin': '21941026004',
    'dudi': '005',
    'zaenal': '096',
    'siswanto': '068',
    'tri djoko': '018',
    'fajri ali': '0410096702',
    'lantip pramono': '017',
    'toto haksoro': '0422016401',
    'padang wardoyo': '0424096905',
    'ari handoko': '051',
    'bob anthony': '051',
    'siti rohmah': '045',
    'agus humaidi': '0410058304',
    'arief robi': '014',
    'nuryati': '0405117704',
    'ali imron': '022',
    'mufti sofyan': '057',
    'irfan alfi': '089',
    'helmi komara': '032',
    'sidik susilo': '045006007',
    'adityas nirmala': '0419086302',
    'asep rosid': '045006002',
    'kurniawan putra': '093',
    'fathullah': '010',
    'daerobby': '049',
    'linda evan': '039',
    'shodik nuryadhin': '19760512002',
    'sodikin': '19850117009',
    'efi rohman': '0401078404',
    'ainin najmi': '0404048903',
    'yudistira': '25110003'
};

const HARI_NAMES = ['', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu', 'Minggu'];

// Clean text helper
function cleanText(str) {
    return String(str || '')
        .toLowerCase()
        .replace(/dr\.|ir\.|s\.t\.|m\.t\.|s\.pd\.|m\.pd\.|m\.kom\.|s\.kom\.|m\.si\.|s\.si\.|m\.m\.|mm|s\.e\.|se|s\.h\.|sh|ipm|ipp|asean eng|iwe|chrm|cphr|s\.ag\.|m\.h\.|mba|bba|m\.ti|m\.msi/g, '')
        .replace(/[^a-z0-9]/g, '')
        .trim();
}

// Synonyms & Spelling Normalization Dictionary
const MK_SYNONYMS = {
    'desain grafis': 'disain grafis',
    'design grafis': 'disain grafis',
    'penddikan agama islam': 'pendidikan agama islam',
    'pengantar management': 'pengantar manajemen',
    'e- businees': 'e-business',
    'e- business': 'e-business',
    'aspek hukum bisnis digital': 'aspek hukum dalam bisnis',
    'user experience & interaksi digital': 'interaksi manusia dan komputer',
    'pemrograman dasar (algo 1)': 'algoritma dan pemrograman i',
    'business intelligence & analytics': 'business inteligent',
    'technopreneurship (kewirausahaan digital)': 'technopreunership',
    'technopreneurship': 'technopreunership',
    'proposal ta': 'proposal skripsi',
    'metodologi peningkatan produktivitas': 'metodologi peningkatan produktifitas',
    'negosiasi & resolusi konflik': 'negosiasi dan resolusi konflik',
    'manajemen teknologi pengembangan produk baru': 'manajemen teknologi dan pengembangan produk baru',
    'dasar pengolahan data & visualisasi': 'aplikasi pengolahan data',
    'pengantar ti & transformasi digital': 'pengantar teknologi informasi',
    'tugas akhir angkatan 22/23': 'skripsi',
    'tugas akhir angkatan 21/22': 'skripsi',
    'tugas akhir': 'skripsi'
};

function normalizeCourseName(raw) {
    const low = String(raw || '').toLowerCase().trim();
    if (MK_SYNONYMS[low]) return cleanText(MK_SYNONYMS[low]);
    for (const [k, v] of Object.entries(MK_SYNONYMS)) {
        if (low.includes(k)) return cleanText(v);
    }
    return cleanText(low);
}

function findCourseCode(rawName, mkList) {
    if (!rawName || !mkList || mkList.length === 0) return '';
    const cleanRaw = cleanText(rawName);

    // 1. Direct clean match
    let found = mkList.find(m => m.clean === cleanRaw);
    if (found) return found.kode;

    // 2. Direct substring match
    found = mkList.find(m => m.clean.includes(cleanRaw) || cleanRaw.includes(m.clean));
    if (found) return found.kode;

    // 3. Normalized / Synonym match
    const normClean = normalizeCourseName(rawName);
    found = mkList.find(m => m.clean === normClean || m.clean.includes(normClean) || normClean.includes(m.clean));
    if (found) return found.kode;

    return '';
}

// Show Toast
function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    let icon = 'ℹ️';
    if (type === 'success') icon = '✅';
    if (type === 'error') icon = '❌';
    if (type === 'warning') icon = '⚠️';
    toast.innerHTML = `<span>${icon}</span> <div>${message}</div>`;
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
    }, 4500);
}

// Switch Navigation Views
function switchView(viewName) {
    state.activeView = viewName;
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.toggle('active', link.getAttribute('data-view') === viewName);
    });
    document.querySelectorAll('.view-section').forEach(sec => {
        sec.classList.toggle('active', sec.id === `view-${viewName}`);
    });

    if (viewName === 'matrix') {
        renderTimetableMatrix();
    } else if (viewName === 'conflicts') {
        renderConflictsPanel();
    }
}

// Check Local API on start
async function checkLocalStatus() {
    try {
        const res = await fetch('api.php?action=status');
        if (!res.ok) return;
        const data = await res.json();
        if (data.source_exists && data.template_exists) {
            document.getElementById('quickLoadBtn')?.classList.add('pulse');
            // Auto quick load on startup for seamless enterprise UX!
            quickLoadLocalFiles();
        }
    } catch (e) {
        console.log('Static mode or API not responding:', e);
    }
}

// Quick Load from API
async function quickLoadLocalFiles() {
    const btn = document.getElementById('quickLoadBtn');
    if (btn) {
        btn.innerHTML = `⏳ Membaca Data...`;
        btn.disabled = true;
    }

    try {
        const res = await fetch('api.php?action=get_files_base64');
        if (!res.ok) throw new Error('Gagal mengambil berkas dari direktori lokal');
        const data = await res.json();

        const srcBinary = Uint8Array.from(atob(data.source_base64), c => c.charCodeAt(0));
        const tplBinary = Uint8Array.from(atob(data.template_base64), c => c.charCodeAt(0));

        state.sourceWb = XLSX.read(srcBinary, { type: 'array' });
        state.templateWb = XLSX.read(tplBinary, { type: 'array' });

        state.sourceFileName = data.source_name;
        state.templateFileName = data.template_name;

        loadTemplateReferences();
        processScheduleData();

        showToast('Data jadwal & template SIAKAD berhasil disinkronkan!', 'success');
    } catch (err) {
        console.error(err);
        showToast('Info: ' + err.message, 'warning');
    } finally {
        if (btn) {
            btn.innerHTML = `⚡ Sinkronisasi Ulang`;
            btn.disabled = false;
        }
        document.getElementById('exportBtn').disabled = false;
    }
}

// Load References from Template
function loadTemplateReferences() {
    if (!state.templateWb) return;

    // MK Kurikulum
    const mkSheet = state.templateWb.Sheets['Daftar MK Kurikulum'];
    if (mkSheet) {
        const raw = XLSX.utils.sheet_to_json(mkSheet, { header: 1 });
        state.templateRefs.mk = raw.slice(1).map(r => ({
            semester: r[0],
            kode: String(r[1] || '').trim(),
            nama: String(r[2] || '').trim(),
            sks: r[3],
            clean: cleanText(r[2] || '')
        })).filter(m => m.kode && m.nama);
    }

    // Dosen
    const dosenSheet = state.templateWb.Sheets['Daftar Dosen'];
    if (dosenSheet) {
        const raw = XLSX.utils.sheet_to_json(dosenSheet, { header: 1 });
        state.templateRefs.dosen = raw.slice(1).map(r => ({
            nip: String(r[0] || '').trim(),
            name: String(r[1] || '').trim(),
            clean: cleanText(r[1] || '')
        })).filter(d => d.nip && d.name);
    }

    // Ruangan
    const ruangSheet = state.templateWb.Sheets['Daftar Ruangan'];
    if (ruangSheet) {
        const raw = XLSX.utils.sheet_to_json(ruangSheet, { header: 1 });
        state.templateRefs.ruang = raw.slice(1).map(r => ({
            id: String(r[0] || '').trim(),
            name: String(r[1] || '').trim(),
            clean: cleanText(r[1] || '')
        })).filter(r => r.id && r.name);
    }

    // Slot Waktu
    const slotSheet = state.templateWb.Sheets['Daftar Slot Waktu'];
    if (slotSheet) {
        const raw = XLSX.utils.sheet_to_json(slotSheet, { header: 1 });
        state.templateRefs.slot = raw.slice(1).map(r => String(r[0] || '').trim()).filter(Boolean);
    }
}

// Matching Functions
function findDosenNip(rawName) {
    if (!rawName) return '';
    const clean = cleanText(rawName);
    if (!clean) return '';

    for (const [key, nip] of Object.entries(DOSEN_ALIASES)) {
        if (clean.includes(key.replace(/[^a-z0-9]/g, ''))) {
            return nip;
        }
    }

    let found = state.templateRefs.dosen.find(d => d.clean === clean || d.clean.includes(clean) || clean.includes(d.clean));
    if (found) return found.nip;

    const words = rawName.toLowerCase().replace(/[,.]/g, ' ').split(/\s+/).filter(w => w.length > 2);
    for (const w of words) {
        found = state.templateRefs.dosen.find(d => d.clean.includes(w));
        if (found) return found.nip;
    }
    return '';
}

function findRuangId(rawRuang) {
    if (!rawRuang) return '';
    const clean = String(rawRuang).toLowerCase().replace(/[^a-z0-9]/g, '');
    if (clean.includes('baja10')) return '10';
    if (clean.includes('baja1')) return '1';
    if (clean.includes('baja2')) return '2';
    if (clean.includes('baja3')) return '3';
    if (clean.includes('baja4')) return '4';
    if (clean.includes('baja5')) return '5';
    if (clean.includes('baja6')) return '6';
    if (clean.includes('baja7')) return '7';
    if (clean.includes('baja8')) return '8';
    if (clean.includes('baja9')) return '9';
    if (clean.includes('lab')) return '11';
    if (clean.includes('online') || clean.includes('daring')) return '13';
    if (clean.includes('workshop')) return '14';
    if (clean.includes('gabung')) return '20';
    return '';
}

function parseTimeSlot(waktuStr) {
    if (!waktuStr) return { start: '', end: '' };
    const str = String(waktuStr).trim().replace(/s\/d/i, '-');
    const parts = str.split('-');
    if (parts.length < 2) return { start: '', end: '' };

    function normalizeTime(t) {
        let val = t.trim().replace('.', ':');
        const match = val.match(/^(\d{1,2}):(\d{2})$/);
        if (match) {
            const h = match[1].padStart(2, '0');
            const m = match[2];
            return `${h}:${m}`;
        }
        return val;
    }

    return {
        start: normalizeTime(parts[0]),
        end: normalizeTime(parts[1])
    };
}

function getHariNumber(hariStr) {
    const h = String(hariStr || '').toLowerCase().trim();
    if (h.startsWith('sen')) return 1;
    if (h.startsWith('sel')) return 2;
    if (h.startsWith('rab')) return 3;
    if (h.startsWith('kam')) return 4;
    if (h.startsWith('jum')) return 5;
    if (h.startsWith('sab')) return 6;
    if (h.startsWith('min')) return 7;
    return 1;
}

// Process schedule data for current activeTab
function processScheduleData() {
    if (!state.sourceWb) return;

    const sheetName = state.activeTab;
    const sheet = state.sourceWb.Sheets[sheetName];
    if (!sheet) {
        state.parsedData = [];
        applyFilter();
        renderTable();
        updateDashboard();
        return;
    }

    const rows = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: '' });
    let curSem = '', curKls = '', curCap = 20, curHari = '';
    const parsed = [];

    for (let i = 0; i < rows.length; i++) {
        const r = rows[i];
        if (r[0] === 'Semester') curSem = String(r[1] || '').trim();
        if (r[0] === 'Kelas') {
            curKls = String(r[1] || '').trim();
            const cap = parseInt(r[6] || r[7] || 0, 10);
            curCap = (cap && cap > 0) ? cap : 20;
        }
        if (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', "Jum'at", 'Sabtu', 'Minggu'].some(h => String(r[0]).trim().startsWith(h))) {
            curHari = String(r[0]).trim();
        }

        if (['Semester', 'Kelas', 'Jurusan', 'NO'].includes(r[0])) continue;

        let waktu = '', mk = '', sksTeori = 0, sksPrak = 0, sksTotal = 0, dosen = '', ruang = '', directCode = '';

        if (sheetName === 'BD') {
            waktu = r[1] || r[2];
            mk = r[3];
            sksTeori = r[4];
            sksPrak = r[5];
            sksTotal = r[6];
            dosen = r[7];
            ruang = r[8];
        } else if (sheetName === 'MRI' || sheetName === 'RPL') {
            waktu = r[1];
            mk = r[2];
            sksTeori = r[3];
            sksPrak = r[4];
            sksTotal = r[5];
            dosen = r[6];
            ruang = r[7];
        } else { // TREM
            waktu = r[1];
            mk = r[2];
            sksTeori = r[3];
            sksPrak = r[4];
            sksTotal = r[5];
            dosen = r[6];
            ruang = r[7];
            if (r[8] && String(r[8]).startsWith('MK')) directCode = String(r[8]).trim();
        }

        if (mk && typeof mk === 'string' && isNaN(mk) && !['MATA KULIAH', 'Teori', 'Praktikum', 'jumlah', 'Jumlah SKS', 'WAKTU', 'HARI', 'TOTAL SKS', 'Total SKS'].includes(mk.trim())) {
            mk = mk.trim();
            let kodeMK = directCode;
            if (!kodeMK) {
                const cleanMk = cleanText(mk);
                const found = state.templateRefs.mk.find(m => m.clean === cleanMk || cleanMk.includes(m.clean) || m.clean.includes(cleanMk));
                if (found) kodeMK = found.kode;
            }

            let sistemKuliah = 1;
            const klsLower = curKls.toLowerCase();
            if (klsLower.includes('malam') || klsLower.includes('sore')) sistemKuliah = 2;
            else if (klsLower.includes('hybrid')) sistemKuliah = 3;

            const semMatch = curSem.match(/(\d+)/);
            const semNum = semMatch ? semMatch[1] : '1';
            let subClass = 'A';
            if (curSem.includes('A') || curKls.includes('A')) subClass = 'A';
            else if (curSem.includes('B') || curKls.includes('B')) subClass = 'B';
            else if (sistemKuliah === 2) subClass = 'M';

            const namaKelas = `${sheetName} ${semNum}${subClass}`;

            let idKelasMhs = 'AP';
            if (sistemKuliah === 2) {
                idKelasMhs = (subClass === 'B') ? 'BS' : 'AS';
            } else {
                idKelasMhs = (subClass === 'B') ? 'BP' : 'AP';
            }

            const hariNum = getHariNumber(curHari);
            const { start, end } = parseTimeSlot(waktu);
            const ruangId = findRuangId(ruang);
            const dosenNip = findDosenNip(dosen);

            let isComplete = (kodeMK !== '' && dosenNip !== '' && ruangId !== '' && start !== '' && end !== '');

            parsed.push({
                id: `row_${i+1}`,
                kodeMK,
                sistemKuliah,
                namaKelas,
                idKelasMhs,
                sebaranKelas: idKelasMhs,
                hari: hariNum,
                jamMulai: start,
                jamSelesai: end,
                ruangId,
                kapasitas: curCap,
                dosenNip,
                isComplete,
                hasConflict: false,
                conflictReasons: [],
                _meta: {
                    sem: curSem,
                    semNum: parseInt(semNum, 10) || 1,
                    kls: curKls,
                    mkNama: mk,
                    sksTeori: sksTeori || 0,
                    sksPrak: sksPrak || 0,
                    sksTotal: sksTotal || 0,
                    dosenNama: dosen,
                    ruangNama: ruang,
                    hariNama: curHari,
                    waktuAsal: waktu
                }
            });
        }
    }

    state.parsedData = parsed;
    detectConflicts();
    applyFilter();
    renderTable();
    updateDashboard();
}

// Conflict Detection Engine
function detectConflicts() {
    const conflicts = [];
    const roomOccupancy = new Map();
    const lecturerOccupancy = new Map();

    // Reset flags
    state.parsedData.forEach(item => {
        item.hasConflict = false;
        item.conflictReasons = [];
    });

    state.parsedData.forEach(item => {
        if (!item.hari || !item.jamMulai || !item.jamSelesai) return;
        const timeKey = `${item.hari}_${item.jamMulai}_${item.jamSelesai}`;

        // Check Room Conflict
        if (item.ruangId && item.ruangId !== '13' && item.ruangId !== '20') { // Skip online / shared
            const rKey = `${timeKey}_R${item.ruangId}`;
            if (roomOccupancy.has(rKey)) {
                const prevItem = roomOccupancy.get(rKey);
                item.hasConflict = true;
                prevItem.hasConflict = true;
                const reason = `Bentrok Ruang (${item.ruangId}) dengan ${prevItem.namaKelas} - ${prevItem._meta.mkNama}`;
                item.conflictReasons.push(reason);
                prevItem.conflictReasons.push(`Bentrok Ruang (${item.ruangId}) dengan ${item.namaKelas} - ${item._meta.mkNama}`);
                conflicts.push({
                    type: 'Ruangan',
                    hari: HARI_NAMES[item.hari],
                    jam: `${item.jamMulai} - ${item.jamSelesai}`,
                    resource: `Ruang ID ${item.ruangId}`,
                    class1: `${item.namaKelas} (${item._meta.mkNama})`,
                    class2: `${prevItem.namaKelas} (${prevItem._meta.mkNama})`
                });
            } else {
                roomOccupancy.set(rKey, item);
            }
        }

        // Check Lecturer Conflict
        if (item.dosenNip) {
            const lKey = `${timeKey}_D${item.dosenNip}`;
            if (lecturerOccupancy.has(lKey)) {
                const prevItem = lecturerOccupancy.get(lKey);
                item.hasConflict = true;
                prevItem.hasConflict = true;
                const reason = `Bentrok Dosen (${item.dosenNip}) dengan ${prevItem.namaKelas} - ${prevItem._meta.mkNama}`;
                item.conflictReasons.push(reason);
                prevItem.conflictReasons.push(`Bentrok Dosen (${item.dosenNip}) dengan ${item.namaKelas} - ${item._meta.mkNama}`);
                conflicts.push({
                    type: 'Dosen',
                    hari: HARI_NAMES[item.hari],
                    jam: `${item.jamMulai} - ${item.jamSelesai}`,
                    resource: `NIP ${item.dosenNip} (${item._meta.dosenNama || ''})`,
                    class1: `${item.namaKelas} (${item._meta.mkNama})`,
                    class2: `${prevItem.namaKelas} (${prevItem._meta.mkNama})`
                });
            } else {
                lecturerOccupancy.set(lKey, item);
            }
        }
    });

    state.conflicts = conflicts;
    const badge = document.getElementById('conflictBadge');
    if (badge) {
        badge.innerText = conflicts.length;
        badge.className = conflicts.length > 0 ? 'nav-badge danger' : 'nav-badge success';
    }
}

// Filter and Search Handler
function applyFilter() {
    let list = [...state.parsedData];

    if (state.filter.search) {
        const q = state.filter.search.toLowerCase();
        list = list.filter(item => 
            item.kodeMK.toLowerCase().includes(q) ||
            item._meta.mkNama.toLowerCase().includes(q) ||
            (item._meta.dosenNama || '').toLowerCase().includes(q) ||
            (item._meta.ruangNama || '').toLowerCase().includes(q) ||
            item.namaKelas.toLowerCase().includes(q)
        );
    }

    if (state.filter.status === 'valid') {
        list = list.filter(item => item.isComplete && !item.hasConflict);
    } else if (state.filter.status === 'review') {
        list = list.filter(item => !item.isComplete);
    } else if (state.filter.status === 'conflict') {
        list = list.filter(item => item.hasConflict);
    }

    if (state.filter.semester !== 'all') {
        const sem = parseInt(state.filter.semester, 10);
        list = list.filter(item => item._meta.semNum === sem);
    }

    if (state.filter.hari !== 'all') {
        const h = parseInt(state.filter.hari, 10);
        list = list.filter(item => item.hari === h);
    }

    state.filteredData = list;
}

// Update Executive Dashboard KPIs
function updateDashboard() {
    const total = state.parsedData.length;
    let mkCount = 0, dosenCount = 0, ruangCount = 0, validCount = 0, totalSks = 0;
    const dayCounts = [0, 0, 0, 0, 0, 0, 0];

    state.parsedData.forEach(item => {
        if (item.kodeMK) mkCount++;
        if (item.dosenNip) dosenCount++;
        if (item.ruangId) ruangCount++;
        if (item.isComplete && !item.hasConflict) validCount++;
        totalSks += (parseInt(item._meta.sksTotal, 10) || 2);
        if (item.hari >= 1 && item.hari <= 6) {
            dayCounts[item.hari]++;
        }
    });

    const percent = total > 0 ? Math.round((validCount / total) * 100) : 0;

    // Update Progress Ring
    const ringEl = document.getElementById('readinessRing');
    const ringText = document.getElementById('readinessText');
    if (ringEl && ringText) {
        ringText.innerText = `${percent}%`;
        const circumference = 251.2;
        const offset = circumference - (percent / 100) * circumference;
        ringEl.style.strokeDashoffset = offset;
    }

    // Update KPIs
    safeSetText('dashTotalKelas', total);
    safeSetText('dashTotalSks', totalSks);
    safeSetText('dashMkMatch', `${mkCount}/${total}`);
    safeSetText('dashDosenMatch', `${dosenCount}/${total}`);
    safeSetText('dashRuangMatch', `${ruangCount}/${total}`);
    safeSetText('dashConflicts', state.conflicts.length);

    // Update Day Bar counts
    for (let h = 1; h <= 6; h++) {
        safeSetText(`dayCount${h}`, dayCounts[h]);
    }
}

function safeSetText(id, val) {
    const el = document.getElementById(id);
    if (el) el.innerText = val;
}

// Render Main Table
function renderTable() {
    const tbody = document.getElementById('tableBody');
    if (!tbody) return;

    if (state.filteredData.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="12">
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <div class="empty-title">Tidak ada jadwal yang sesuai filter</div>
                        <p>Cobalah untuk mengubah kata kunci pencarian atau reset filter di bagian atas.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = state.filteredData.map((item, idx) => {
        let badgeClass = 'success';
        let badgeText = '✓ Lengkap';
        let conflictWarn = '';

        if (item.hasConflict) {
            badgeClass = 'danger';
            badgeText = `🚨 Bentrok (${item.conflictReasons.length})`;
            conflictWarn = `<div style="font-size:10.5px;color:#f87171;margin-top:2px;">${item.conflictReasons[0]}</div>`;
        } else if (!item.isComplete) {
            badgeClass = 'warning';
            const missing = [];
            if (!item.kodeMK) missing.push('MK');
            if (!item.dosenNip) missing.push('Dosen');
            if (!item.ruangId) missing.push('Ruang');
            if (!item.jamMulai || !item.jamSelesai) missing.push('Jam');
            badgeText = `⚠️ Review (${missing.join(',')})`;
        }

        const isChecked = state.selectedIds.has(item.id);

        return `
            <tr data-id="${item.id}" class="${item.hasConflict ? 'has-conflict' : ''}">
                <td>
                    <input type="checkbox" class="row-checkbox" ${isChecked ? 'checked' : ''} onchange="toggleSelectRow('${item.id}', this.checked)" />
                </td>
                <td>${idx + 1}</td>
                <td>
                    <span class="status-pill ${badgeClass}">${badgeText}</span>
                    ${conflictWarn}
                </td>
                <td>
                    <div class="code-badge">${item.kodeMK || '<span style="color:#ef4444">KOSONG</span>'}</div>
                    <div style="font-size:11.5px;color:var(--text-muted);font-weight:600;margin-top:2px;">${item._meta.mkNama}</div>
                </td>
                <td>
                    <input type="text" class="cell-input" value="${item.namaKelas}" onchange="updateItemField('${item.id}', 'namaKelas', this.value)" />
                </td>
                <td>
                    <select class="cell-select" onchange="updateItemField('${item.id}', 'sistemKuliah', this.value)">
                        <option value="1" ${item.sistemKuliah == 1 ? 'selected' : ''}>1 - Reguler</option>
                        <option value="2" ${item.sistemKuliah == 2 ? 'selected' : ''}>2 - Sore/Malam</option>
                        <option value="3" ${item.sistemKuliah == 3 ? 'selected' : ''}>3 - Hybrid</option>
                    </select>
                </td>
                <td>
                    <select class="cell-select" style="width:65px;" onchange="updateItemField('${item.id}', 'idKelasMhs', this.value)">
                        <option value="AP" ${item.idKelasMhs === 'AP' ? 'selected' : ''}>AP</option>
                        <option value="BP" ${item.idKelasMhs === 'BP' ? 'selected' : ''}>BP</option>
                        <option value="AS" ${item.idKelasMhs === 'AS' ? 'selected' : ''}>AS</option>
                        <option value="BS" ${item.idKelasMhs === 'BS' ? 'selected' : ''}>BS</option>
                    </select>
                </td>
                <td>
                    <select class="cell-select" style="width:85px;" onchange="updateItemField('${item.id}', 'hari', this.value)">
                        ${[1,2,3,4,5,6,7].map(h => `<option value="${h}" ${item.hari == h ? 'selected' : ''}>${HARI_NAMES[h]}</option>`).join('')}
                    </select>
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:3px;">
                        <input type="text" class="cell-input" style="width:52px;padding:3px;font-family:monospace;" value="${item.jamMulai}" placeholder="08:00" onchange="updateItemField('${item.id}', 'jamMulai', this.value)" />
                        <span>-</span>
                        <input type="text" class="cell-input" style="width:52px;padding:3px;font-family:monospace;" value="${item.jamSelesai}" placeholder="09:30" onchange="updateItemField('${item.id}', 'jamSelesai', this.value)" />
                    </div>
                </td>
                <td>
                    <select class="cell-select" onchange="updateItemField('${item.id}', 'ruangId', this.value)">
                        <option value="">-- Pilih Ruang --</option>
                        ${state.templateRefs.ruang.map(r => `<option value="${r.id}" ${item.ruangId == r.id ? 'selected' : ''}>${r.name}</option>`).join('')}
                    </select>
                    ${item._meta.ruangNama ? `<div style="font-size:10px;color:var(--text-dim);">Asal: ${item._meta.ruangNama}</div>` : ''}
                </td>
                <td>
                    <input type="number" class="cell-input" style="width:55px;" value="${item.kapasitas}" min="1" max="100" onchange="updateItemField('${item.id}', 'kapasitas', this.value)" />
                </td>
                <td>
                    <select class="cell-select" style="max-width:220px;" onchange="updateItemField('${item.id}', 'dosenNip', this.value)">
                        <option value="">-- Pilih Dosen --</option>
                        ${state.templateRefs.dosen.map(d => `<option value="${d.nip}" ${item.dosenNip === d.nip ? 'selected' : ''}>${d.nip} - ${d.name}</option>`).join('')}
                    </select>
                    ${item._meta.dosenNama ? `<div style="font-size:10px;color:var(--text-dim);" title="${item._meta.dosenNama}">Asal: ${item._meta.dosenNama}</div>` : ''}
                </td>
                <td>
                    <button class="btn btn-outline btn-sm" onclick="openDrawer('${item.id}')" title="Buka Detail">
                        🔍 Detail
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

// Update single item field
window.updateItemField = function(itemId, field, value) {
    const item = state.parsedData.find(i => i.id === itemId);
    if (!item) return;

    item[field] = value;
    if (field === 'idKelasMhs') item.sebaranKelas = value;

    item.isComplete = (item.kodeMK !== '' && item.dosenNip !== '' && item.ruangId !== '' && item.jamMulai !== '' && item.jamSelesai !== '');

    detectConflicts();
    applyFilter();
    renderTable();
    updateDashboard();
};

// Checkbox selection & bulk actions
window.toggleSelectRow = function(id, isChecked) {
    if (isChecked) state.selectedIds.add(id);
    else state.selectedIds.delete(id);
    updateBulkBar();
};

function toggleSelectAll(isChecked) {
    if (isChecked) {
        state.filteredData.forEach(item => state.selectedIds.add(item.id));
    } else {
        state.selectedIds.clear();
    }
    updateBulkBar();
    renderTable();
}

function updateBulkBar() {
    const bar = document.getElementById('bulkActionBar');
    const countEl = document.getElementById('selectedCount');
    if (!bar || !countEl) return;
    if (state.selectedIds.size > 0) {
        bar.classList.add('visible');
        countEl.innerText = `${state.selectedIds.size} baris dipilih`;
    } else {
        bar.classList.remove('visible');
    }
}

// Bulk Actions
function bulkAssignRoom(roomId) {
    if (!roomId) return;
    state.selectedIds.forEach(id => {
        const item = state.parsedData.find(i => i.id === id);
        if (item) {
            item.ruangId = roomId;
            item.isComplete = (item.kodeMK !== '' && item.dosenNip !== '' && item.ruangId !== '' && item.jamMulai !== '' && item.jamSelesai !== '');
        }
    });
    detectConflicts();
    applyFilter();
    renderTable();
    updateDashboard();
    showToast(`Ruangan berhasil diatur untuk ${state.selectedIds.size} kelas terpilih!`, 'success');
}

function bulkAssignCapacity(capacity) {
    const cap = parseInt(capacity, 10);
    if (!cap || cap <= 0) return;
    state.selectedIds.forEach(id => {
        const item = state.parsedData.find(i => i.id === id);
        if (item) item.kapasitas = cap;
    });
    applyFilter();
    renderTable();
    showToast(`Kapasitas (${cap}) berhasil diterapkan!`, 'success');
}

// Render Timetable Matrix
function renderTimetableMatrix() {
    const container = document.getElementById('matrixGrid');
    if (!container) return;

    const timeSlots = [
        '08:00 - 09:30',
        '10:00 - 11:30',
        '10:30 - 12:45',
        '13:00 - 15:15',
        '18:30 - 20:00',
        '20:15 - 21:45'
    ];

    let html = `
        <div class="matrix-header-cell">Waktu</div>
        <div class="matrix-header-cell">Senin</div>
        <div class="matrix-header-cell">Selasa</div>
        <div class="matrix-header-cell">Rabu</div>
        <div class="matrix-header-cell">Kamis</div>
        <div class="matrix-header-cell">Jum'at</div>
        <div class="matrix-header-cell">Sabtu</div>
    `;

    timeSlots.forEach(slot => {
        const [slotStart] = slot.split(' - ');
        html += `<div class="matrix-time-cell">${slot}</div>`;

        for (let day = 1; day <= 6; day++) {
            // Find schedules for this day and matching starting hour
            const matches = state.parsedData.filter(item => {
                if (item.hari !== day) return false;
                if (!item.jamMulai) return false;
                // Match approximately based on hour
                const itemHour = parseInt(item.jamMulai.split(':')[0], 10);
                const slotHour = parseInt(slotStart.split(':')[0], 10);
                return Math.abs(itemHour - slotHour) <= 1;
            });

            html += `<div class="matrix-slot-cell">`;
            matches.forEach(m => {
                const semClass = `sem-${m._meta.semNum || 1}`;
                const roomName = (state.templateRefs.ruang.find(r => r.id === m.ruangId) || {}).name || m._meta.ruangNama || 'R. Kosong';
                html += `
                    <div class="schedule-card ${semClass}" onclick="openDrawer('${m.id}')">
                        <div class="schedule-card-title">${m.namaKelas}: ${m._meta.mkNama}</div>
                        <div class="schedule-card-meta">
                            <span>📍 ${roomName}</span>
                            <span>⏰ ${m.jamMulai}-${m.jamSelesai}</span>
                        </div>
                    </div>
                `;
            });
            html += `</div>`;
        }
    });

    container.innerHTML = html;
}

// Render Conflicts Panel
function renderConflictsPanel() {
    const listContainer = document.getElementById('conflictsList');
    const countBanner = document.getElementById('conflictTotalText');
    if (!listContainer) return;

    if (state.conflicts.length === 0) {
        listContainer.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon" style="color:var(--success);">🎉</div>
                <div class="empty-title" style="color:var(--success);">Bebas Bentrok Jadwal!</div>
                <p>Tidak ada bentrok ruangan maupun bentrok pengajar pada jadwal perkuliahan prodi ini.</p>
            </div>
        `;
        if (countBanner) countBanner.innerText = 'Semua jadwal aman dari bentrok.';
        return;
    }

    if (countBanner) {
        countBanner.innerText = `Ditemukan ${state.conflicts.length} bentrok jadwal yang memerlukan penyesuaian:`;
    }

    listContainer.innerHTML = state.conflicts.map((c, i) => `
        <div class="conflict-item">
            <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                    <span class="status-pill danger">🚨 Bentrok ${c.type}</span>
                    <strong style="color:var(--text-bright);">${c.resource}</strong>
                    <span style="color:var(--text-dim);">&bull; ${c.hari}, ${c.jam}</span>
                </div>
                <div style="font-size:12.5px;color:var(--text-muted);display:flex;gap:12px;">
                    <div>🔸 <strong>Kelas A:</strong> ${c.class1}</div>
                    <div>🔸 <strong>Kelas B:</strong> ${c.class2}</div>
                </div>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="switchView('table')">
                Perbaiki di Tabel
            </button>
        </div>
    `).join('');
}

// Drawer: Open & Close
window.openDrawer = function(id) {
    const item = state.parsedData.find(i => i.id === id);
    if (!item) return;

    state.drawerItem = item;
    const drawer = document.getElementById('slideDrawer');
    const backdrop = document.getElementById('drawerBackdrop');
    const body = document.getElementById('drawerBody');

    const dosenObj = state.templateRefs.dosen.find(d => d.nip === item.dosenNip);
    const ruangObj = state.templateRefs.ruang.find(r => r.id === item.ruangId);

    body.innerHTML = `
        <div class="drawer-group">
            <span class="drawer-label">Mata Kuliah & Kode SIAKAD</span>
            <div class="drawer-value-box">
                <div style="font-weight:700;font-size:14px;">${item._meta.mkNama}</div>
                <div style="display:flex;gap:8px;margin-top:6px;">
                    <span class="code-badge">${item.kodeMK || 'KODE BELUM ADA'}</span>
                    <span class="status-pill success">${item._meta.sksTotal || 2} SKS (Teori: ${item._meta.sksTeori}, Prak: ${item._meta.sksPrak})</span>
                </div>
            </div>
        </div>

        <div class="drawer-group">
            <span class="drawer-label">Identitas Kelas & Program Studi</span>
            <div class="drawer-value-box">
                <div>Prodi: <strong>${state.activeTab}</strong> &bull; Semester: <strong>${item._meta.sem}</strong></div>
                <div>Nama Kelas SIAKAD: <strong>${item.namaKelas}</strong> (${item.idKelasMhs})</div>
                <div>Sistem Kuliah: <strong>${item.sistemKuliah === 1 ? 'Reguler' : item.sistemKuliah === 2 ? 'Reguler Sore' : 'Hybrid'}</strong></div>
                <div>Kapasitas: <strong>${item.kapasitas} Mahasiswa</strong></div>
            </div>
        </div>

        <div class="drawer-group">
            <span class="drawer-label">Waktu & Ruangan</span>
            <div class="drawer-value-box">
                <div>Hari: <strong>${HARI_NAMES[item.hari]}</strong> &bull; Jam: <strong>${item.jamMulai} - ${item.jamSelesai}</strong></div>
                <div>Ruangan Terpetakan: <strong>${ruangObj ? ruangObj.name : 'Belum Ditentukan'}</strong> (ID: ${item.ruangId || '-'})</div>
                <div style="color:var(--text-dim);font-size:11px;margin-top:4px;">Teks Asal Excel: "${item._meta.ruangNama || '-'}" &bull; Waktu: "${item._meta.waktuAsal || '-'}"</div>
            </div>
        </div>

        <div class="drawer-group">
            <span class="drawer-label">Dosen Pengajar</span>
            <div class="drawer-value-box">
                <div>Nama: <strong>${dosenObj ? dosenObj.name : item._meta.dosenNama}</strong></div>
                <div>NIP: <strong class="code-badge">${item.dosenNip || 'NIP KOSONG'}</strong></div>
                <div style="color:var(--text-dim);font-size:11px;margin-top:4px;">Nama Asal Excel: "${item._meta.dosenNama || '-'}"</div>
            </div>
        </div>

        ${item.hasConflict ? `
            <div class="drawer-group">
                <span class="drawer-label" style="color:var(--danger);">Peringatan Bentrok Jadwal</span>
                <div class="drawer-value-box" style="border-color:var(--danger-border);background:var(--danger-subtle);">
                    ${item.conflictReasons.map(r => `<div>⚠️ ${r}</div>`).join('')}
                </div>
            </div>
        ` : ''}
    `;

    drawer.classList.add('open');
    backdrop.classList.add('active');
};

function closeDrawer() {
    document.getElementById('slideDrawer')?.classList.remove('open');
    document.getElementById('drawerBackdrop')?.classList.remove('active');
}

// Export to SIAKAD Excel (.xlsx)
async function exportToExcel() {
    if (!state.templateWb || state.parsedData.length === 0) {
        showToast('Data jadwal belum siap untuk diekspor!', 'warning');
        return;
    }

    const exportBtn = document.getElementById('exportBtn');
    const origText = exportBtn.innerHTML;
    exportBtn.innerHTML = `⏳ Menyiapkan SIAKAD...`;
    exportBtn.disabled = true;

    try {
        const rows = state.parsedData.map(item => ({
            'Kode MK (Isian Lihat Daftar MK Kurikulum)': item.kodeMK,
            'Sistem Kuliah (Isian lihat Daftar Sistem Kuliah, Gunakan Pemisah Koma " , " Untuk Mendatakan Sebaran Sistem Kuliah)': item.sistemKuliah,
            'Nama Kelas (Isian)': item.namaKelas,
            'Kelas Mahasiswa (Akan Mengisi Pada Detail Kelas, Isian Lihat Daftar Kelas Mahasiswa)': item.idKelasMhs,
            'Sebaran Kelas Mahasiswa (Gunakan Pemisah Koma " , " Untuk Mendatakan Sebaran Kelas Mahasiswa, Isian Lihat Daftar Kelas Mahasiswa)': item.sebaranKelas,
            'Hari (Isian 1-7, 1 = Senin, dst)': parseInt(item.hari, 10),
            'Jam Mulai (Lihat Daftar Slot Waktu)': item.jamMulai,
            'Jam Selesai (Lihat Daftar Slot Waktu)': item.jamSelesai,
            'Ruangan (Lihat Daftar Ruangan)': item.ruangId,
            'Kapasitas (Isian)': parseInt(item.kapasitas, 10),
            'Dosen Pengajar (Pilih dari daftar dosen, gunakan NIP, maksimal 1 dosen per kelas)': item.dosenNip
        }));

        const wsFormatIsian = XLSX.utils.json_to_sheet(rows);
        state.templateWb.Sheets['Format Isian'] = wsFormatIsian;

        const outBinary = XLSX.write(state.templateWb, { type: 'array', bookType: 'xlsx' });
        const blob = new Blob([outBinary], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });

        const filename = `template_import_kelas_${state.activeTab}_TERISI.xlsx`;
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);

        // Save on local disk via api.php
        try {
            const base64 = btoa(new Uint8Array(outBinary).reduce((data, byte) => data + String.fromCharCode(byte), ''));
            await fetch('api.php?action=save_exported', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ base64: base64, filename: filename })
            });
        } catch (e) {
            console.log('Local save ignored:', e);
        }

        showToast(`File Excel ${filename} berhasil diunduh dan tersimpan di folder lokal!`, 'success');
    } catch (err) {
        console.error(err);
        showToast('Gagal mengekspor file: ' + err.message, 'error');
    } finally {
        exportBtn.innerHTML = origText;
        exportBtn.disabled = false;
    }
}

// Print View
function printSchedule() {
    window.print();
}

// Initialize Application Events
document.addEventListener('DOMContentLoaded', () => {
    checkLocalStatus();

    // Sidebar navigation view switcher
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const view = link.getAttribute('data-view');
            switchView(view);
        });
    });

    // Quick Load
    document.getElementById('quickLoadBtn')?.addEventListener('click', quickLoadLocalFiles);

    // Export Button
    document.getElementById('exportBtn')?.addEventListener('click', exportToExcel);

    // Print Button
    document.getElementById('printBtn')?.addEventListener('click', printSchedule);

    // Prodi Pills Switcher
    document.querySelectorAll('.prodi-pill').forEach(pill => {
        pill.addEventListener('click', async () => {
            document.querySelectorAll('.prodi-pill').forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            state.activeTab = pill.getAttribute('data-prodi');

            // Fetch template for this prodi from api.php
            try {
                const res = await fetch(`api.php?action=get_files_base64&prodi=${state.activeTab}`);
                if (res.ok) {
                    const data = await res.json();
                    if (data.template_base64) {
                        const tplBinary = Uint8Array.from(atob(data.template_base64), c => c.charCodeAt(0));
                        state.templateWb = XLSX.read(tplBinary, { type: 'array' });
                        state.templateFileName = data.template_name;
                        loadTemplateReferences();
                    }
                }
            } catch (e) {
                console.log('Using local template buffer:', e);
            }

            processScheduleData();
            if (state.activeView === 'matrix') renderTimetableMatrix();
            if (state.activeView === 'conflicts') renderConflictsPanel();
            showToast(`Beralih ke Program Studi ${state.activeTab} (${state.parsedData.length} sesi perkuliahan terdeteksi)`, 'info');
        });
    });

    // Search input
    document.getElementById('searchInput')?.addEventListener('input', (e) => {
        state.filter.search = e.target.value;
        applyFilter();
        renderTable();
    });

    // Status Filter
    document.getElementById('statusFilter')?.addEventListener('change', (e) => {
        state.filter.status = e.target.value;
        applyFilter();
        renderTable();
    });

    // Semester Filter
    document.getElementById('semesterFilter')?.addEventListener('change', (e) => {
        state.filter.semester = e.target.value;
        applyFilter();
        renderTable();
    });

    // Hari Filter
    document.getElementById('hariFilter')?.addEventListener('change', (e) => {
        state.filter.hari = e.target.value;
        applyFilter();
        renderTable();
    });

    // Select All Checkbox
    document.getElementById('selectAllCheckbox')?.addEventListener('change', (e) => {
        toggleSelectAll(e.target.checked);
    });

    // Bulk actions
    document.getElementById('bulkSetRoomBtn')?.addEventListener('click', () => {
        const roomId = prompt('Masukkan ID Ruang untuk baris terpilih (Contoh: 1 untuk Baja 1, 2 untuk Baja 2, 11 untuk Lab):', '1');
        if (roomId) bulkAssignRoom(roomId);
    });

    document.getElementById('bulkSetCapacityBtn')?.addEventListener('click', () => {
        const cap = prompt('Masukkan Kapasitas Mahasiswa baru untuk baris terpilih:', '25');
        if (cap) bulkAssignCapacity(cap);
    });

    // Handle Prodi Template Upload
    document.getElementById('prodiTemplateInput')?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(evt) {
            const data = new Uint8Array(evt.target.result);
            state.templateWb = XLSX.read(data, { type: 'array' });
            state.templateFileName = file.name;
            loadTemplateReferences();
            processScheduleData();
            showToast(`Template kurikulum ${state.activeTab} berhasil dimuat dari ${file.name}!`, 'success');
        };
        reader.readAsArrayBuffer(file);
    });

    // Drawer close
    document.getElementById('closeDrawerBtn')?.addEventListener('click', closeDrawer);
    document.getElementById('drawerBackdrop')?.addEventListener('click', closeDrawer);
});

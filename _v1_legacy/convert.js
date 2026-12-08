/**
 * SiJadwal - Multi-Prodi CLI Converter
 * Mendukung prodi: TREM, RPL (TRPL), BD (Bisnis Digital), MRI (Relasi Industri)
 * Penggunaan:
 *   node convert.js               (default: TREM)
 *   node convert.js --prodi=RPL
 *   node convert.js --prodi=BD
 *   node convert.js --prodi=MRI
 *   node convert.js --all
 */

const fs = require('fs');
const path = require('path');
let xlsx;
try {
    xlsx = require('./assets/js/xlsx.full.min.js');
} catch (e) {
    xlsx = require('xlsx');
}

const WORKSPACE_DIR = __dirname;
const SRC_FILE = path.join(WORKSPACE_DIR, 'jadwal semeter ganjil 2026-2027.xlsx');
const TPL_FILE = path.join(WORKSPACE_DIR, 'template_import_kelas.xlsx');

// Parse CLI flags
let targetProdi = 'TREM';
let convertAll = false;

process.argv.slice(2).forEach(arg => {
    if (arg.startsWith('--prodi=')) {
        targetProdi = arg.split('=')[1].toUpperCase();
    } else if (arg === '--all') {
        convertAll = true;
    }
});

console.log('=====================================================');
console.log('   SiJadwal Pro - Multi-Prodi Academic Converter     ');
console.log('=====================================================');

if (!fs.existsSync(SRC_FILE)) {
    console.error(`Error: File sumber tidak ditemukan di ${SRC_FILE}`);
    process.exit(1);
}
if (!fs.existsSync(TPL_FILE)) {
    console.error(`Error: File template tidak ditemukan di ${TPL_FILE}`);
    process.exit(1);
}

const wbSrc = xlsx.read(fs.readFileSync(SRC_FILE), { type: 'buffer' });
const tplBuffer = fs.readFileSync(TPL_FILE);

// Load Template References
const wbTplRef = xlsx.read(tplBuffer, { type: 'buffer' });
const mkRefData = xlsx.utils.sheet_to_json(wbTplRef.Sheets['Daftar MK Kurikulum'], { header: 1 });
const dosenRefData = xlsx.utils.sheet_to_json(wbTplRef.Sheets['Daftar Dosen'], { header: 1 });
const ruangRefData = xlsx.utils.sheet_to_json(wbTplRef.Sheets['Daftar Ruangan'], { header: 1 });

const dosenList = dosenRefData.slice(1).map(r => ({
    nip: String(r[0] || '').trim(),
    name: String(r[1] || '').trim(),
    clean: cleanText(r[1] || '')
})).filter(d => d.nip && d.name);

const ruangList = ruangRefData.slice(1).map(r => ({
    id: String(r[0] || '').trim(),
    name: String(r[1] || '').trim(),
    clean: cleanText(r[1] || '')
})).filter(r => r.id && r.name);

const mkMap = new Map();
mkRefData.slice(1).forEach(r => {
    if (r[1] && r[2]) {
        mkMap.set(cleanText(r[2]), String(r[1]).trim());
    }
});

const dosenAliases = {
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

function cleanText(str) {
    return String(str || '')
        .toLowerCase()
        .replace(/dr\.|ir\.|s\.t\.|m\.t\.|s\.pd\.|m\.pd\.|m\.kom\.|s\.kom\.|m\.si\.|s\.si\.|m\.m\.|mm|s\.e\.|se|s\.h\.|sh|ipm|ipp|asean eng|iwe|chrm|cphr|s\.ag\.|m\.h\.|mba|bba|m\.ti|m\.msi/g, '')
        .replace(/[^a-z0-9]/g, '')
        .trim();
}

function findDosenNip(rawName) {
    if (!rawName) return '';
    const clean = cleanText(rawName);
    if (!clean) return '';

    for (const [key, nip] of Object.entries(dosenAliases)) {
        if (clean.includes(key.replace(/[^a-z0-9]/g, ''))) return nip;
    }

    let found = dosenList.find(d => d.clean === clean || d.clean.includes(clean) || clean.includes(d.clean));
    if (found) return found.nip;

    const words = rawName.toLowerCase().replace(/[,.]/g, ' ').split(/\s+/).filter(w => w.length > 2);
    for (const w of words) {
        found = dosenList.find(d => d.clean.includes(w));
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
    if (clean.includes('online')) return '13';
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

function findCourseCode(rawName, mkList) {
    if (!rawName) return '';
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

// Convert a single prodi sheet
function convertProdi(sheetName) {
    const sheet = wbSrc.Sheets[sheetName];
    if (!sheet) {
        console.warn(`Peringatan: Sheet "${sheetName}" tidak ditemukan di file sumber.`);
        return;
    }

    const prodiTplFiles = {
        'TREM': 'template_import_kelas.xlsx',
        'RPL': 'template_import_kelas_20261 RPL.xlsx',
        'BD': 'template_import_kelas_20261 BD.xlsx',
        'MRI': 'template_import_kelas_20261 MRI.xlsx'
    };
    const tplPath = path.join(WORKSPACE_DIR, prodiTplFiles[sheetName] || 'template_import_kelas.xlsx');
    if (!fs.existsSync(tplPath)) {
        console.warn(`Peringatan: File template untuk ${sheetName} tidak ditemukan di ${tplPath}`);
        return;
    }

    const curTplBuffer = fs.readFileSync(tplPath);
    const wbTplProdi = xlsx.read(curTplBuffer, { type: 'buffer' });

    // Load MK list for this prodi
    const curMkList = [];
    const curMkRef = xlsx.utils.sheet_to_json(wbTplProdi.Sheets['Daftar MK Kurikulum'], { header: 1 });
    curMkRef.slice(1).forEach(r => {
        if (r[1] && r[2]) {
            curMkList.push({
                kode: String(r[1]).trim(),
                nama: String(r[2]).trim(),
                clean: cleanText(r[2])
            });
        }
    });

    console.log(`\n>>> Memproses Program Studi: [${sheetName}] (Template: ${path.basename(tplPath)}) ...`);
    const rows = xlsx.utils.sheet_to_json(sheet, { header: 1, defval: '' });
    let curSem = '', curKls = '', curCap = 20, curHari = '';
    const resultRows = [];

    for (let i = 0; i < rows.length; i++) {
        const r = rows[i];
        if (r[0] === 'Semester') curSem = String(r[1] || '').trim();
        if (r[0] === 'Kelas') {
            curKls = String(r[1] || '').trim();
            for (let c = 2; c < r.length; c++) {
                const num = parseInt(r[c], 10);
                if (num && num >= 5 && num <= 100) {
                    curCap = num;
                    break;
                }
            }
        }
        if (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', "Jum'at", 'Sabtu', 'Minggu'].some(h => String(r[0]).trim().startsWith(h))) {
            curHari = String(r[0]).trim();
        }

        if (['Semester', 'Kelas', 'Jurusan', 'NO'].includes(r[0])) continue;
        if (r.join(' ').includes('DOSEN LB')) break;

        let waktu = '', mk = '', dosen = '', ruang = '', directCode = '';

        if (sheetName === 'BD') {
            waktu = r[1] || r[2];
            mk = r[3];
            dosen = r[7];
            ruang = r[8];
        } else if (sheetName === 'MRI' || sheetName === 'RPL') {
            waktu = r[1];
            mk = r[2];
            dosen = r[6];
            ruang = r[7];
        } else { // TREM
            waktu = r[1];
            mk = r[2];
            dosen = r[6];
            ruang = r[7];
            if (r[8] && String(r[8]).startsWith('MK')) directCode = String(r[8]).trim();
        }

        if (mk && typeof mk === 'string' && isNaN(mk) && !['MATA KULIAH', 'Teori', 'Praktikum', 'jumlah', 'Jumlah SKS', 'WAKTU', 'HARI', 'TOTAL SKS', 'Total SKS'].includes(mk.trim())) {
            mk = mk.trim();
            let kodeMK = directCode || findCourseCode(mk, curMkList);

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

            resultRows.push({
                'Kode MK (Isian Lihat Daftar MK Kurikulum)': kodeMK,
                'Sistem Kuliah (Isian lihat Daftar Sistem Kuliah, Gunakan Pemisah Koma " , " Untuk Mendatakan Sebaran Sistem Kuliah)': sistemKuliah,
                'Nama Kelas (Isian)': namaKelas,
                'Kelas Mahasiswa (Akan Mengisi Pada Detail Kelas, Isian Lihat Daftar Kelas Mahasiswa)': idKelasMhs,
                'Sebaran Kelas Mahasiswa (Gunakan Pemisah Koma " , " Untuk Mendatakan Sebaran Kelas Mahasiswa, Isian Lihat Daftar Kelas Mahasiswa)': idKelasMhs,
                'Hari (Isian 1-7, 1 = Senin, dst)': hariNum,
                'Jam Mulai (Lihat Daftar Slot Waktu)': start,
                'Jam Selesai (Lihat Daftar Slot Waktu)': end,
                'Ruangan (Lihat Daftar Ruangan)': ruangId,
                'Kapasitas (Isian)': curCap,
                'Dosen Pengajar (Pilih dari daftar dosen, gunakan NIP, maksimal 1 dosen per kelas)': dosenNip
            });
        }
    }

    console.log(`Berhasil mengekstrak ${resultRows.length} baris jadwal untuk ${sheetName}.`);

    // Fresh copy of template workbook for this prodi
    const wbOut = xlsx.read(curTplBuffer, { type: 'buffer' });
    const wsFormatIsian = xlsx.utils.json_to_sheet(resultRows);
    wbOut.Sheets['Format Isian'] = wsFormatIsian;

    const outFilename = `template_import_kelas_${sheetName}_TERISI.xlsx`;
    const outPath = path.join(WORKSPACE_DIR, outFilename);
    const outBuf = xlsx.write(wbOut, { type: 'buffer', bookType: 'xlsx' });
    fs.writeFileSync(outPath, outBuf);

    console.log(`File tersimpan: -> ${outFilename}`);
}

// Execute
if (convertAll) {
    ['TREM', 'RPL', 'BD', 'MRI'].forEach(convertProdi);
} else {
    convertProdi(targetProdi);
}

console.log('\n=====================================================');
console.log('   Konversi selesai! Siap di-upload ke SIAKAD.       ');
console.log('=====================================================\n');

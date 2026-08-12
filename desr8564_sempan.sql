-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table desr8564_sempan.berita
DROP TABLE IF EXISTS `berita`;
CREATE TABLE IF NOT EXISTS `berita` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Admin Desa',
  `tanggal_publikasi` date NOT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `views_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `berita_slug_unique` (`slug`),
  KEY `berita_kategori_index` (`kategori`),
  KEY `berita_status_index` (`status`),
  KEY `berita_tanggal_publikasi_index` (`tanggal_publikasi`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.berita: ~28 rows (approximately)
DELETE FROM `berita`;
INSERT INTO `berita` (`id`, `judul`, `slug`, `konten`, `kategori`, `gambar`, `penulis`, `tanggal_publikasi`, `status`, `views_count`, `created_at`, `updated_at`) VALUES
	(1, 'Penyaluran Bantuan Langsung Tunai (BLT) Dana Desa Bulan Desember 2025', 'penyaluran-bantuan-langsung-tunai-blt-dana-desa-bulan-desember-2025', 'Pemerintah Desa Sempan telah menyalurkan Bantuan Langsung Tunai (BLT) Dana Desa untuk bulan Desember 2025. Penyaluran ini dilaksanakan di Balai Desa Sempan dan dihadiri oleh Kepala Desa, Perangkat Desa, BPD, dan masyarakat penerima manfaat. \n\n                Kepala Desa Sempan dalam sambutannya menyampaikan bahwa BLT Dana Desa ini diharapkan dapat membantu meringankan beban ekonomi masyarakat yang kurang mampu. "Kami berharap bantuan ini dapat dimanfaatkan sebaik-baiknya untuk kebutuhan sehari-hari," ujarnya.\n\n                Proses penyaluran berjalan dengan lancar dan tertib. Setiap Keluarga Penerima Manfaat (KPM) menerima bantuan tunai sesuai dengan ketentuan yang berlaku. Pemerintah Desa berkomitmen untuk terus transparan dan akuntabel dalam pengelolaan Dana Desa demi kesejahteraan masyarakat.', 'Pemerintahan', NULL, 'Admin Desa', '2025-12-14', 'published', 407, '2025-12-15 19:19:24', '2026-08-10 18:16:34'),
	(2, 'Gotong Royong Membersihkan Saluran Irigasi Menjelang Musim Tanam', 'gotong-royong-membersihkan-saluran-irigasi-menjelang-musim-tanam', 'Warga Desa Sempan bersama-sama melaksanakan kegiatan gotong royong membersihkan saluran irigasi utama desa pada hari Minggu kemarin. Kegiatan ini dilakukan sebagai persiapan menyambut musim tanam padi yang akan segera tiba.\n\n                Gotong royong dimulai sejak pukul 07.00 WIB, dengan fokus membersihkan sampah dan endapan lumpur yang menghambat aliran air. Antusiasme warga sangat tinggi, terlihat dari banyaknya partisipasi dari berbagai kalangan, mulai dari pemuda hingga orang tua.\n\n                "Irigasi yang lancar sangat penting untuk keberhasilan panen kita. Dengan gotong royong ini, kita memastikan air dapat mengalir merata ke seluruh sawah warga," kata Ketua Kelompok Tani Desa Sempan. Kegiatan diakhiri dengan makan bersama sebagai wujud kebersamaan warga.', 'Kegiatan', NULL, 'Humas Desa', '2025-12-11', 'published', 349, '2025-12-15 19:19:24', '2026-08-10 10:43:42'),
	(3, 'Pelatihan Kewirausahaan untuk Ibu-Ibu PKK Desa Sempan', 'pelatihan-kewirausahaan-untuk-ibu-ibu-pkk-desa-sempan', 'Tim Penggerak PKK Desa Sempan mengadakan pelatihan kewirausahaan pembuatan kerajinan tangan dari bahan daur ulang. Pelatihan ini bertujuan untuk meningkatkan keterampilan dan kemandirian ekonomi ibu-ibu rumah tangga di desa.\n\n                Pelatihan menghadirkan narasumber dari Dinas Koperasi dan UMKM Kabupaten. Para peserta diajarkan cara mengolah limbah plastik menjadi tas belanja yang bernilai ekonomis. Selain itu, juga diberikan materi tentang pemasaran produk secara online.\n\n                "Kami ingin ibu-ibu di Desa Sempan tidak hanya kreatif, tetapi juga bisa menghasilkan pendapatan tambahan untuk keluarga," ujar Ketua TP PKK Desa Sempan. Hasil karya peserta pelatihan rencananya akan dipamerkan dalam bazar desa mendatang.', 'Pemberdayaan', NULL, 'Sekretariat PKK', '2025-12-09', 'published', 205, '2025-12-15 19:19:24', '2026-08-10 03:46:32'),
	(4, 'Jadwal Pelayanan Posyandu Balita dan Lansia Bulan Januari 2025', 'jadwal-pelayanan-posyandu-balita-dan-lansia-bulan-januari-2025', 'Diberitahukan kepada seluruh warga Desa Sempan, bahwa kegiatan Posyandu Balita dan Lansia untuk bulan Januari 2025 akan dilaksanakan pada tanggal 10 Januari 2025 bertempat di Polindes Desa Sempan.\n\n                Kegiatan akan dimulai pukul 08.00 WIB sampai selesai. Adapun layanan yang diberikan meliputi penimbangan berat badan, pengukuran tinggi badan, pemberian vitamin, imunisasi dasar lengkap, dan pemeriksaan kesehatan lansia.\n\n                Diharapkan para orang tua yang memiliki balita dan warga lansia dapat hadir tepat waktu. Mari kita jaga kesehatan keluarga demi mewujudkan Desa Sempan yang sehat dan sejahtera.', 'Kesehatan', 'berita/01KCJFCXPZWZKJX2TGRJJPXRY8.png', 'Bidan Desa', '2025-12-17', 'published', 241, '2025-12-15 19:19:24', '2026-08-10 08:45:47'),
	(5, 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) Tahun Anggaran 2025', 'musyawarah-perencanaan-pembangunan-desa-musrenbangdes-tahun-anggaran-2025', 'Pemerintah Desa Sempan menggelar Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) untuk menyusun Rencana Kerja Pemerintah Desa (RKPDes) Tahun Anggaran 2025. Acara ini dihadiri oleh Camat, Pendamping Desa, BPD, LPMD, Tokoh Masyarakat, dan perwakilan perempuan.\n\n                Dalam musyawarah ini, dibahas berbagai usulan prioritas pembangunan, mulai dari infrastruktur jalan, pemberdayaan ekonomi, hingga peningkatan kualitas kesehatan dan pendidikan. Setiap usulan didiskusikan secara mendalam untuk menentukan skala prioritas yang paling mendesak bagi kemajuan desa.\n\n                Hasil kesepakatan Musrenbangdes ini akan menjadi dasar penyusunan APBDes Tahun 2025. "Partisipasi aktif masyarakat dalam perencanaan pembangunan sangat penting agar program yang dijalankan benar-benar sesuai dengan kebutuhan warga," tegas Kepala Desa Sempan.', 'Pemerintahan', NULL, 'Admin Desa', '2025-12-02', 'published', 377, '2025-12-15 19:19:24', '2026-08-10 03:51:49'),
	(6, 'REMBUG STUNTING DESA SEMPAN TAHUN 2026', '-', 'Kegiatan Rembuk Stunting Desa Sempan dilaksanakan sebagai bentuk komitmen bersama dalam upaya pencegahan dan penanganan stunting demi mewujudkan generasi yang sehat, kuat, dan cerdas.\n\nKami memahami kekhawatiran para orang tua ketika anak mengalami demam setelah imunisasi atau kegiatan Posyandu. Namun, demam ringan merupakan hal yang wajar sebagai tanda tubuh anak sedang membentuk daya tahan tubuh.\n\nUmumnya demam hanya berlangsung sementara sekitar 24 jam, sehingga orang tua tidak perlu terlalu khawatir. Tetap perhatikan kondisi anak, berikan ASI atau cairan yang cukup, serta istirahat yang cukup.\n\nNamun, apabila demam berlangsung lebih dari 24 jam, kemungkinan terdapat penyakit penyerta lainnya seperti gejala batuk, pilek, atau kondisi kesehatan lain.\n\nMari bersama rutin datang ke Posyandu untuk memantau tumbuh kembang anak dan menjaga kesehatan keluarga. 💚\n\nAyo lawan dan basmi stunting demi masa depan anak-anak yang lebih sehat dan berkualitas💪\n\n#RembukStunting #DesaSempan #Posyandu #CegahStunting #GenerasiSehat #PemerintahDesaSempan', 'umum', 'berita/01KS79W2EACCBPHDR69CAR6JZV.jpeg', 'Admin Desa', '2026-05-22', 'published', 90, '2026-05-22 00:37:20', '2026-08-09 22:00:07'),
	(10, 'Pembagian Bantuan Langsung Tunai (BLT) bulan April dan Mei Tahun 2026', 'Pembagian BLT di Desa Sempan', 'Pemerintah Desa Sempan telah melaksanakan penyaluran Bantuan Langsung Tunai (BLT) Dana Desa untuk bulan April dan Mei Tahun 2026 pada hari Senin, 25 Mei 2026 kepada masyarakat penerima manfaat.\n\nPenyaluran BLT Dana Desa ini merupakan bentuk perhatian pemerintah dalam membantu dan meringankan kebutuhan masyarakat serta mendukung kesejahteraan warga desa.\n\nDiharapkan bantuan yang diterima dapat dimanfaatkan sebaik mungkin untuk kebutuhan pokok dan keperluan keluarga sehari-hari.\n\nSemoga bantuan ini dapat memberikan manfaat dan membantu meningkatkan kesejahteraan masyarakat Desa Sempan.\n\n#BLTDanaDesa\n#DesaSempan\n#PemerintahDesaSempan\n#DanaDesa2026\n#MelayaniMasyarakat', 'Sosial', 'berita/01KSEP46ZNH602580JPSNKHNEG.jpg', 'Admin Desa', '2026-05-25', 'published', 113, '2026-05-24 21:26:11', '2026-08-09 23:41:31'),
	(11, 'Serah Terima Bantuan Hewan Kurban dari PT. GML dan PT. THEP', 'Bantuan Hewan Kurban ', 'Pemerintah Desa Sempan mengucapkan terima kasih kepada PT. GML dan PT. THEP atas bantuan hewan kurban yang telah diberikan kepada masyarakat Desa Sempan. \n\nPT. GML menyerahkan bantuan kurban berupa satu ekor sapi dan PT. THEP menyerahkan bantuan kurban berupa dua ekor kambing.\n\nSemoga bantuan dan kepedulian ini menjadi amal ibadah, membawa keberkahan, serta semakin mempererat hubungan silaturahmi dan kebersamaan antara perusahaan dengan masyarakat.\n\n“Idul Adha mengajarkan arti keikhlasan, kepedulian, dan berbagi kepada sesama.”\nSemoga semangat berbagi ini terus membawa manfaat bagi masyarakat Desa Sempan.', 'Sosial', 'berita/01KT33451C6FYTKJEQT9WRTCR8.jpg', 'Admin Desa', '2026-05-26', 'published', 120, '2026-06-01 19:38:09', '2026-08-09 21:07:01'),
	(15, '📢Samsat Keliling Hadir Di Desa Sempan📢', 'samsat-keliling-hadir-di-desa-sempan', '🚐 SAMSAT KELILING HADIR DI DESA SEMPAN! 🚐\n\nHalo masyarakat Desa Sempan dan sekitarnya! 👋\n\nManfaatkan layanan Samsat Keliling untuk mempermudah pembayaran pajak kendaraan bermotor tanpa harus datang ke kantor Samsat.\n\n📍 Lokasi: Kantor Desa Sempan\n📅 Hari/Tanggal: Kamis, 11 Juni 2026\n🕗 Waktu: Pukul 08.00 WIB s.d. selesai\n\n✅ Pembayaran Pajak Kendaraan Bermotor Tahunan\n✅ Cepat, Mudah, dan Dekat\n\nMari menjadi warga yang taat pajak demi mendukung pembangunan daerah yang lebih maju dan sejahtera.\n\n"Taat Pajak Sejak Awal, Berkendara Aman dan Nyaman."\n\nJangan lupa membawa:\n📄 STNK Asli\n📄 KTP Asli Pemilik Kendaraan\n\nAyo manfaatkan layanan ini dan ajak keluarga serta tetangga Anda! 🚗🏍️\n\n#SamsatKeliling #DesaSempan #TaatPajak #SamsatBangka #BakudaBabel #PajakKendaraan #PemerintahDesaSempan #BangkaBelitung', 'Pengumuman', NULL, 'Admin Desa', '2026-06-10', 'published', 90, '2026-06-10 01:19:49', '2026-08-10 00:12:09'),
	(17, 'Pawai Obor Desa Sempan ', 'Peringatan 1 Muharram 1448 ', 'Mari sambut Tahun Baru Islam dengan langkah yang penuh makna dan cahaya 🌟\nBersama kita hidupkan semangat hijrah, mempererat ukhuwah, serta menumbuhkan generasi yang berakhlak mulia.\n\n🗓️ : Sabtu, 20 Juni 2026\n🕋 : 19.30 (Ba’da Isya) s/d selesai\n📍 :  Rute sesuai brosur\n\n🔥 Nyalakan obor, kobarkan semangat hijrah, dan jadikan setiap langkah sebagai jalan menuju ridha-Nya.\n\n🎁 *Akan ada pembagian hadiah pada malam pawai untuk menambah semangat dan kemeriahan acara*\n\nMari hadir bersama keluarga, sahabat, dan warga sekitar untuk memeriahkan momen Tahun Baru Islam ini 🤲✨\n\n*“Cahaya Muharram 1448 H: Menyalakan Semangat Hijrah, Membangun Generasi Berakhlak Mulia.”*\n\nAyo ramaikan Pawai Obor 1448 H! 🌙🔥\n\n#PawaiObor1448H #Muharram1448H #TahunBaruIslam #SemangatHijrah #GenerasiBerakhlakMulia', 'Pengumuman', 'berita/01KVEXXATNM1NX2FBR11VY04EZ.jpg', 'Admin Desa', '2026-06-19', 'published', 86, '2026-06-18 20:13:38', '2026-08-10 13:16:17'),
	(18, 'Pengumuman Pemenang Lomba Pawai Obor 1 Muharram 1448 H', 'pengumuman-pemenang-lomba-pawai-obor-1-muharram-144', 'Alhamdulillah, rangkaian kegiatan Pawai Obor dalam rangka menyambut Tahun Baru Islam 1 Muharram 1448 H telah berlangsung dengan meriah, aman, dan penuh semangat kebersamaan.\n\nBerdasarkan hasil penilaian dewan juri, ditetapkan para pemenang sebagai berikut:\n\n🥇 Juara 1 : RT 08\n🥈 Juara 2 : RT 04\n🥉 Juara 3 : RT 01\n\nSelamat kepada para pemenang atas kreativitas, kekompakan, dan semangat yang telah ditunjukkan. Terima kasih kepada seluruh peserta, panitia, aparat desa, dan masyarakat yang telah berpartisipasi serta menyukseskan kegiatan ini.\n\nSemoga semangat Tahun Baru Islam menjadi momentum untuk mempererat ukhuwah, meningkatkan keimanan, dan membangun kebersamaan di Desa Sempan yang lebih baik.\n\n"Hijrah Menuju Pribadi yang Lebih Baik, Bersatu Membangun Desa yang Lebih Maju." ✨🕯️\n\n#PawaiObor1448H #TahunBaruIslam #1Muharram1448H #DesaSempan #KarangTaruna #SemangatHijrah #KebersamaanMasyarakat', 'Pengumuman', 'berita/01KWBA3NYKEZJMFV97MCPEA48S.jpg', 'Admin Desa', '2026-06-30', 'published', 48, '2026-06-29 20:45:33', '2026-08-10 03:45:38'),
	(19, 'Desa Sempan Meraih Prestasi Juara 1 Lomba Arsip Tingkat Kabupaten Bangka nya', 'desa-sempan-meraih-prestasi-juara-1-lomba-arsip-tingkat-kabupaten-bangka-nya', 'Alhamdulillah, Desa Sempan kembali menorehkan prestasi dengan meraih 🥇Juara 1 Lomba Pengelolaan Tertib Arsip Desa Tingkat Kabupaten Bangka Tahun 2026🏆\n\nPrestasi ini merupakan hasil kerja keras, dedikasi, dan sinergi seluruh perangkat desa dalam mewujudkan tata kelola arsip yang tertib, rapi, dan profesional. Penghargaan ini menjadi motivasi untuk terus meningkatkan kualitas pelayanan administrasi kepada masyarakat.\n\nTerima kasih kepada semua pihak yang telah berkontribusi dan mendukung pencapaian ini. Semoga prestasi ini dapat dipertahankan serta menjadi inspirasi untuk terus memberikan yang terbaik bagi kemajuan Desa Sempan.\n\n"Arsip tertata, pelayanan prima, Desa Sempan semakin berjaya." 💙✨\n\n#DesaSempan #Juara1 #PengelolaanKearsipan #PrestasiDesa #Bangka\n#PelayananPublik\n#KearsipanDesa #BanggaDesaSempan', 'Pengumuman', 'berita/01KWBB9WSWCY4X9KKFPGCQQH9N.jpg', 'Admin Desa', '2026-06-30', 'published', 45, '2026-06-29 21:06:25', '2026-08-10 03:52:39'),
	(20, 'Pembagian Bantuan Langsung Tunai (BLT) Dana Desa bulan Juni Tahun 2026', 'pembagian-bantuan', 'Pemerintah Desa Sempan telah melaksanakan penyaluran Bantuan Langsung Tunai (BLT) Dana Desa untuk bulan Juni Tahun 2026 kepada 19 masyarakat penerima manfaat yaitu sebesar Rp 300.000.\n\nPenyaluran BLT Dana Desa ini merupakan bentuk perhatian pemerintah dalam membantu dan meringankan kebutuhan masyarakat serta mendukung kesejahteraan warga desa.\n\nDiharapkan bantuan yang diterima dapat dimanfaatkan sebaik mungkin untuk kebutuhan pokok dan keperluan keluarga sehari-hari.\n\nSemoga bantuan ini dapat memberikan manfaat dan membantu meningkatkan kesejahteraan masyarakat Desa Sempan.\n\n#BLTDanaDesa\n#DesaSempan\n#PemerintahDesaSempan\n#DanaDesa2026\n#MelayaniMasyarakat', 'Sosial', 'berita/01KWBBFDD50HF44PSK1K4AAQ5M.jpg', 'Admin Desa', '2026-06-30', 'published', 44, '2026-06-29 21:09:26', '2026-08-09 20:36:18'),
	(23, '𝐇𝐀𝐒𝐈𝐋 𝐑𝐀𝐏𝐀𝐓 𝐏𝐄𝐑𝐒𝐈𝐀𝐏𝐀𝐍 𝐏𝐄𝐑𝐈𝐍𝐆𝐀𝐓𝐀𝐍 𝐇𝐔𝐓 𝐊𝐄-𝟖𝟏 𝐊𝐄𝐌𝐄𝐑𝐃𝐄𝐊𝐀𝐀𝐍 𝐑𝐄𝐏𝐔𝐁𝐋𝐈𝐊 𝐈𝐍𝐃𝐎𝐍𝐄𝐒𝐈𝐀 𝐃𝐄𝐒𝐀 𝐒𝐄𝐌𝐏𝐀𝐍', 'https://www.facebook.com/share/p/1DdznQzEsQ/', 'Dalam rangka menyambut dan memeriahkan Hari Ulang Tahun ke-81 Kemerdekaan Republik Indonesia, Pemerintah Desa Sempan telah melaksanakan rapat persiapan guna membahas rangkaian kegiatan yang akan dilaksanakan.\n\nBerdasarkan hasil rapat, telah disepakati beberapa agenda kegiatan sebagai berikut:\n\n🇮🇩 𝐔𝐩𝐚𝐜𝐚𝐫𝐚 𝐏𝐞𝐫𝐢𝐧𝐠𝐚𝐭𝐚𝐧 𝐇𝐔𝐓 𝐤𝐞-𝟖𝟏 𝐊𝐞𝐦𝐞𝐫𝐝𝐞𝐤𝐚𝐚𝐧 𝐑𝐞𝐩𝐮𝐛𝐥𝐢𝐤 𝐈𝐧𝐝𝐨𝐧𝐞𝐬𝐢𝐚\n📅 𝐒𝐞𝐧𝐢𝐧, 𝟏𝟕 𝐀𝐠𝐮𝐬𝐭𝐮𝐬 𝟐𝟎𝟐𝟔\n🕐 𝐏𝐮𝐤𝐮𝐥 : 𝟎𝟕.𝟎𝟎 𝐖𝐈𝐁\n📍 𝐋𝐚𝐩𝐚𝐧𝐠𝐚𝐧 𝐁𝐨𝐥𝐚 𝐉𝐥. 𝐒𝐞𝐥𝐞𝐧𝐝𝐚𝐧𝐠 (𝐑𝐓.𝟎𝟔)\n\n🎉 𝐏𝐚𝐰𝐚𝐢 𝐝𝐚𝐧 𝐊𝐚𝐫𝐧𝐚𝐯𝐚𝐥 𝐊𝐞𝐦𝐞𝐫𝐝𝐞𝐤𝐚𝐚𝐧\n📅 𝐒𝐞𝐧𝐢𝐧, 𝟏𝟕 𝐀𝐠𝐮𝐬𝐭𝐮𝐬 𝟐𝟎𝟐𝟔\n🕐 𝐏𝐮𝐤𝐮𝐥 𝟏𝟑.𝟎𝟎 𝐖𝐈𝐁\n🚩 𝐒𝐭𝐚𝐫𝐭: 𝐊𝐚𝐧𝐭𝐨𝐫 𝐃𝐞𝐬𝐚 𝐒𝐞𝐦𝐩𝐚𝐧 \n🏁 𝐅𝐢𝐧𝐢𝐬𝐡: 𝐏𝐮𝐥𝐥 𝐁𝐚𝐩𝐚𝐤 𝐒𝐮𝐣𝐚𝐫(𝐑𝐓 𝟎𝟖)\n\n🏆 𝐁𝐞𝐫𝐛𝐚𝐠𝐚𝐢 𝐓𝐮𝐫𝐧𝐚𝐦𝐞𝐧 𝐇𝐔𝐓 𝐑𝐈 𝐤𝐞-𝟖𝟏\nDalam rangka memeriahkan peringatan HUT ke-81 Kemerdekaan Republik Indonesia, panitia juga akan menyelenggarakan 𝐛𝐞𝐫𝐛𝐚𝐠𝐚𝐢 𝐭𝐮𝐫𝐧𝐚𝐦𝐞𝐧 yang dapat diikuti oleh masyarakat Desa Sempan. 𝐈𝐧𝐟𝐨𝐫𝐦𝐚𝐬𝐢 𝐦𝐞𝐧𝐠𝐞𝐧𝐚𝐢 𝐣𝐞𝐧𝐢𝐬 𝐭𝐮𝐫𝐧𝐚𝐦𝐞𝐧, 𝐣𝐚𝐝𝐰𝐚𝐥 𝐩𝐞𝐥𝐚𝐤𝐬𝐚𝐧𝐚𝐚𝐧, 𝐬𝐞𝐫𝐭𝐚 𝐦𝐞𝐤𝐚𝐧𝐢𝐬𝐦𝐞 𝐩𝐞𝐧𝐝𝐚𝐟𝐭𝐚𝐫𝐚𝐧 𝐚𝐤𝐚𝐧 𝐝𝐢𝐮𝐦𝐮𝐦𝐤𝐚𝐧 𝐬𝐞𝐜𝐚𝐫𝐚 𝐛𝐞𝐫𝐭𝐚𝐡𝐚𝐩.\n\nMari kita sukseskan seluruh rangkaian kegiatan HUT RI ke-81 dengan semangat persatuan, kebersamaan, dan cinta tanah air. Ajak keluarga, sahabat, dan seluruh masyarakat Desa Sempan untuk ikut berpartisipasi memeriahkan perayaan kemerdekaan.\n\n"Bersatu, Bergerak, Maju Bersama untuk Indonesia yang Lebih Baik."', 'Kegiatan', 'berita/01KYVJ6V4231BKDCCX2YEFMWEC.jpg', 'Admin Desa', '2026-07-31', 'published', 0, '2026-07-31 00:45:02', '2026-07-31 00:46:19'),
	(26, 'Program Bina Desa dari Fakultas Hukum Universitas Bangka Belitung Tahun 2026 tema Afordable and Clean Energy (Energi Bersih dan Terjangkau SDGs 7)', 'program-bina-desa-dari-fakultas-hukum-universitas-bangka-belitung-tahun-2026-tema-afordable-and-clean-energy-energi-bersih-dan-terjangkau-sdgs-7', 'Sinergi untuk Desa yang Lebih Maju 🤝🌱\n\nPemerintah Desa Sempan bersama mahasiswa *Program Pemberdayaan Fakultas Hukum Universitas Bangka Belitung Tahun 2026* berkomitmen membangun kolaborasi dalam meningkatkan pengetahuan, kepedulian, dan pemberdayaan masyarakat.\n\nTerima kasih kepada seluruh peserta yang telah berpartisipasi dan berkontribusi dalam kegiatan ini. Semoga ilmu dan pengalaman yang dibagikan menjadi manfaat nyata bagi masyarakat serta memperkuat semangat gotong royong untuk kemajuan Desa Sempan.\n\n*Bersama berkarya, bersama membangun desa!* 🇮🇩💙', 'Umum', 'berita/01KZ7T7SNKAYMQTEMHSBSN5SCP.jpeg', 'Admin Desa', '2026-07-07', 'published', 14, '2026-08-04 18:57:32', '2026-08-10 03:54:21'),
	(27, 'Sosialisasi Tertib Berlalu Lintas', 'sosialisasi-tertib-berlalu-lintas', 'Keselamatan di jalan merupakan tanggung jawab bersama. Melalui kegiatan sosialisasi tertib berlalu lintas ini, kami mengajak seluruh masyarakat untuk semakin meningkatkan kesadaran akan pentingnya mematuhi setiap peraturan lalu lintas demi menciptakan jalan yang aman, tertib, dan nyaman bagi semua pengguna jalan.\n\nSetiap perjalanan memiliki tujuan yang ingin dicapai, namun tidak ada yang lebih berharga daripada keselamatan. Oleh karena itu, biasakan untuk selalu menggunakan helm berstandar SNI saat berkendara, baik sebagai pengendara maupun penumpang, meskipun hanya menempuh perjalanan yang dekat. Helm bukan sekadar pelengkap, melainkan pelindung utama yang dapat mengurangi risiko cedera serius apabila terjadi kecelakaan.\n\nSelain menggunakan helm, mari selalu berkendara dengan penuh kehati-hatian. Patuhi rambu-rambu lalu lintas, lengkapi surat-surat kendaraan, jangan melawan arus, jangan menggunakan telepon genggam saat berkendara, hindari berkendara dalam kondisi mengantuk atau di bawah pengaruh alkohol, serta selalu jaga kecepatan sesuai batas yang telah ditentukan. Ingatlah bahwa keluarga menanti kita pulang dengan selamat.\n\nMari jadikan keselamatan sebagai budaya, bukan hanya saat ada pemeriksaan, tetapi dalam setiap perjalanan yang kita lakukan. Satu tindakan sederhana seperti memakai helm dan berkendara dengan hati-hati dapat melindungi diri sendiri, keluarga, dan pengguna jalan lainnya.\n\n"Helm Terpasang, Keselamatan Terjamin. Tertib Berlalu Lintas, Selamat Sampai Tujuan." 🛵⛑️\n\n#SosialisasiTertibBerlaluLintas #UtamakanKeselamatan #PakaiHelmSNI #SafetyRiding #PeloporKeselamatan #TertibLaluLintas #SelamatSampaiTujuan', 'Umum', 'berita/01KZ7V8FFK5RV3CM1EQKK7YA74.jpeg', 'Admin Desa', '2026-07-17', 'published', 12, '2026-08-04 19:15:23', '2026-08-09 23:18:03'),
	(28, 'Gerakan Aksi Sekolah (GAS KIETAA) 🌱 Komunikasikan • Informasikan • Edukasikan Tata Kelola Sampah', 'gerakan-aksi-sekolah-gas-kietaa-komunikasikan-informasikan-edukasikan-tata-kelola-sampah', 'Semangat gotong royong kembali diwujudkan melalui kegiatan Gerakan Aksi Sekolah (GAS KIETAA) yang dilaksanakan di Kantor Desa Sempan, bersama dengan siswa tingkat SD dan SMP di Desa Sempan. Kegiatan ini menjadi sarana untuk menanamkan kesadaran sejak dini akan pentingnya menjaga kebersihan lingkungan serta membangun rasa tanggung jawab terhadap lingkungan sekitar.\n\nMelalui aksi nyata membersihkan lingkungan bersama, para siswa belajar bahwa perubahan besar dimulai dari langkah-langkah kecil yang dilakukan secara bersama-sama. Gotong royong bukan hanya tentang membersihkan lingkungan, tetapi juga mempererat kebersamaan, meningkatkan kepedulian sosial, serta membentuk karakter generasi muda yang peduli, disiplin, dan bertanggung jawab.\n\nTerima kasih kepada seluruh siswa, guru, pemerintah desa, dan semua pihak yang telah berpartisipasi dalam menyukseskan kegiatan ini. Semoga semangat menjaga kebersihan dan melestarikan lingkungan terus tumbuh dan menjadi budaya dalam kehidupan sehari-hari.\n\n"Lingkungan bersih adalah cerminan masyarakat yang peduli. Mari bergerak bersama, mulai dari diri sendiri untuk Desa Sempan yang lebih bersih, sehat, dan nyaman." 🌿🤝\n\n#GerakanAksiSekolah #GASKIETAA #GotongRoyong #DesaSempan #PeduliLingkungan #TataKelolaSampah #SekolahPeduliLingkungan #BersihItuSehat #AksiNyata #GenerasiPeduliLingkungan', 'Kegiatan', 'berita/01KZ7VD4GGB4VPK3TYZ7M48H2N.jpeg', 'Admin Desa', '2026-07-24', 'published', 22, '2026-08-04 19:17:56', '2026-08-10 03:53:30'),
	(29, 'Pembagian Bantuan Langsung Tunai (BLT) Dana Desa bulan Juli Tahun 2026', 'pembagian-bantuan-langsung-tunai-blt-dana-desa-bulan-juli-tahun-2026', 'Pemerintah Desa Sempan telah melaksanakan penyaluran Bantuan Langsung Tunai (BLT) Dana Desa untuk bulan Juli Tahun 2026 kepada 19 masyarakat penerima manfaat yaitu sebesar Rp 300.000.\n\nPenyaluran BLT Dana Desa ini merupakan bentuk perhatian pemerintah dalam membantu dan meringankan kebutuhan masyarakat serta mendukung kesejahteraan warga desa.\n\nDiharapkan bantuan yang diterima dapat dimanfaatkan sebaik mungkin untuk kebutuhan pokok dan keperluan keluarga sehari-hari.\n\nSemoga bantuan ini dapat memberikan manfaat dan membantu meningkatkan kesejahteraan masyarakat Desa Sempan.\n\n#BLTDanaDesa\n#DesaSempan\n#PemerintahDesaSempan\n#DanaDesa2026\n#MelayaniMasyarakat', 'Sosial', 'berita/01KZ7VN6CEN7KSR3E1JETBEPVG.jpeg', 'Admin Desa', '2026-07-28', 'published', 22, '2026-08-04 19:22:20', '2026-08-10 13:42:44'),
	(30, 'HONDA BABEL COLLABORATION 2026 HADIR DI DESA SEMPAN', 'honda-babel-collaboration-2026-hadir-di-desa-sempan', '\nWarga Desa Sempan dan sekitarnya, jangan sampai ketinggalan keseruannya! 🤩\n\n📍 Halaman Kantor Desa Sempan, Pemali\n📅 Jumat, 7 Agustus 2026\n🕑 14.00 WIB – Selesai\n\nNikmati berbagai kegiatan seru yang telah disiapkan:\n✨ Senam Sehat\n🎮 Fun Games\n🎤 Karaoke Berhadiah\n🎁 Doorprize Menarik\n🏍️ Sales Exhibition Honda\n🔧 Service Ekonomis\n\nAjak keluarga, teman, dan kerabat untuk meramaikan acara ini. Selain bisa menikmati hiburan, Anda juga dapat memanfaatkan layanan servis ekonomis serta melihat berbagai produk unggulan Honda.\n\nMari bersama-sama ciptakan momen yang penuh kebersamaan, keseruan, dan tentunya membawa pulang hadiah menarik! Sampai jumpa di Honda Babel Collaboration 2026! ❤️🖤\n\n#HondaBabel #HondaOneHeart #HondaCollaboration2026 #DesaSempan #Pemali HondaCare AHASS FunGames Doorprize SenamSehat ServiceEkonomis BangkaBelitung', 'Umum', 'berita/01KZ827ZEXGA4SM68QKMV3ECW7.jpeg', 'Admin Desa', '2026-07-30', 'published', 10, '2026-08-04 21:17:27', '2026-08-10 03:44:45'),
	(32, 'IMBAUAN KEPADA SELURUH MASYARAKAT DESA SEMPAN', 'imbauan-kepada-seluruh-masyarakat-desa-sempan', 'Dalam rangka menyemarakkan peringatan HUT ke-81 Kemerdekaan Republik Indonesia, diimbau kepada seluruh masyarakat Desa Sempan agar \n𝐦𝐮𝐥𝐚𝐢 𝐭𝐚𝐧𝐠𝐠𝐚𝐥 𝟏 𝐀𝐠𝐮𝐬𝐭𝐮𝐬  𝟐𝟎𝟐𝟔 𝐦𝐞𝐦𝐚𝐬𝐚𝐧𝐠 𝐁𝐞𝐧𝐝𝐞𝐫𝐚 𝐌𝐞𝐫𝐚𝐡 𝐏𝐮𝐭𝐢𝐡, 𝐮𝐦𝐛𝐮𝐥-𝐮𝐦𝐛𝐮𝐥  di lingkungan rumah maupun tempat usaha. Partisipasi aktif seluruh warga diharapkan dapat menciptakan suasana yang meriah, mempererat semangat persatuan, serta menumbuhkan rasa cinta tanah air.\n\nMari bersama-sama menyukseskan seluruh rangkaian kegiatan HUT ke-81 Kemerdekaan Republik Indonesia dengan menjaga ketertiban, keamanan, dan semangat gotong royong. Semoga peringatan tahun ini menjadi momentum untuk memperkuat persaudaraan, meningkatkan semangat kebersamaan, serta membangun Desa Sempan yang semakin maju, kompak, dan sejahtera.\n\nAtas perhatian dan partisipasi seluruh masyarakat, kami ucapkan terima kasih. Mari kita semarakkan bulan kemerdekaan dengan penuh semangat, kebersamaan, dan rasa bangga sebagai bangsa Indonesia.\n\n𝐃𝐢𝐫𝐠𝐚𝐡𝐚𝐲𝐮 𝐑𝐞𝐩𝐮𝐛𝐥𝐢𝐤 𝐈𝐧𝐝𝐨𝐧𝐞𝐬𝐢𝐚 𝐤𝐞-𝟖𝟏\n"𝐁𝐞𝐫𝐬𝐚𝐭𝐮, 𝐁𝐞𝐫𝐝𝐚𝐮𝐥𝐚𝐭, 𝐑𝐚𝐤𝐲𝐚𝐭 𝐒𝐞𝐣𝐚𝐡𝐭𝐞𝐫𝐚, 𝐈𝐧𝐝𝐨𝐧𝐞𝐬𝐢𝐚 𝐌𝐚𝐣𝐮."🇮🇩\n𝐌𝐞𝐫𝐝𝐞𝐤𝐚! 𝐌𝐞𝐫𝐝𝐞𝐤𝐚! 𝐌𝐞𝐫𝐝𝐞𝐤𝐚', 'Umum', 'berita/01KZ82EQSNBK0APT6XAF0KPXS6.jpeg', 'Admin Desa', '2026-08-03', 'published', 13, '2026-08-04 21:21:09', '2026-08-10 03:40:21'),
	(33, 'AYO RAMAIKAN HUT KE-81 KEMERDEKAAN REPUBLIK INDONESIA DI DESA SEMPAN', 'ayo-ramaikan-hut-ke-81-kemerdekaan-republik-indonesia-di-desa-sempan', 'Mari bersama-sama memeriahkan Hari Ulang Tahun ke-81 Kemerdekaan Republik Indonesia dengan penuh semangat persatuan, kebersamaan, dan cinta tanah air.\n\n🎖️ *Upacara Peringatan HUT ke-81 RI*\n📅 Senin, 17 Agustus 2026\n🕖 Pukul 07.00 WIB\n📍 Lapangan Bola Jl. Selendang (RT.06)\n\n🎉 *Pawai dan Karnaval Kemerdekaan*\n📅 Senin, 17 Agustus 2026\n🕐 Pukul 13.00 WIB\n📍 Start: Kantor Desa Sempan (RT.01)\n➡️ RT.02\n➡️ RT.05 (Panggung Penghormatan)\n➡️ RT.06\n🏁 Finish: RT.08 (Pull Bapak Sujar)\n\n📢 *Pendaftaran GRATIS!*\n🗓️ Batas akhir pendaftaran: *16 Agustus 2026*\n\nMari tampilkan kreativitas terbaik melalui pawai dan karnaval yang meriah. Ajak keluarga, sahabat, komunitas, serta seluruh masyarakat Desa Sempan untuk ikut menyemarakkan peringatan hari bersejarah bangsa kita.\n\n*Bersatu, Berdaulat, Rakyat Sejahtera, Indonesia Maju.*\n\n🇮🇩 *Dirgahayu Republik Indonesia ke-81*\n*Mari Kita Sukseskan HUT RI ke-81 di Desa Sempan!*', 'Umum', 'berita/01KZ82HR260PSWKJGY51TTHBM7.jpeg', 'Admin Desa', '2026-08-03', 'published', 11, '2026-08-04 21:22:47', '2026-08-10 03:50:07'),
	(34, 'TURNAMEN BOLA VOLI DESA SEMPAN', 'turnamen-bola-voli-desa-sempan', 'Saatnya menunjukkan semangat sportivitas, kekompakan, dan kebersamaan dalam ajang Turnamen Bola Voli Desa Sempan!\n\nMari jadikan momentum peringatan HUT ke-81 Kemerdekaan Republik Indonesia sebagai ajang mempererat tali persaudaraan melalui olahraga yang sehat, kompetitif, dan penuh semangat.\n\n📌 *Informasi Turnamen*\n📝 *Pendaftaran:* 3 – 7 Agustus 2025\n💰 *Biaya Pendaftaran:* Rp250.000,-/Tim (Putra/Putri)\n👥 *Peserta:* Khusus Warga Desa Sempan & Tim Undangan\n📋 *Technical Meeting:*\n🗓️ 7 Agustus 2025\n🕓 Pukul 16.00 WIB\n📍 Balai Desa Sempan\n🏐 *Pertandingan Dimulai:* 10 Agustus 2025\n🏆 *Sistem Pertandingan:* Cabut Lot\n\n📞 *Contact Person:*\n*Abuh* – *0831-5074-1170*\n\nMari ramaikan turnamen ini dengan menjunjung tinggi nilai *sportivitas, solidaritas, dan persaudaraan*. Menang adalah kebanggaan, namun menjaga persahabatan adalah kemenangan yang sesungguhnya.\n\n*"Sportivitas dalam Bermain, Persaudaraan Selamanya!"* 🇮🇩\n\n#TurnamenVoliDesaSempan #HUTRI81 #DesaSempan #VoliDesa #Sportivitas #Persaudaraan #KarangTaruna #IndonesiaMaju', 'Umum', 'berita/01KZ82KRC4D0JC0NNDFBYDT566.jpeg', 'Admin Desa', '2026-08-03', 'published', 11, '2026-08-04 21:23:53', '2026-08-09 21:37:39'),
	(35, 'TURNAMEN CATUR HUT RI KE-81 DESA SEMPAN', 'turnamen-catur-hut-ri-ke-81-desa-sempan', 'Asah strategi, uji kemampuan, dan raih prestasi dalam Turnamen Catur HUT ke-81 Kemerdekaan Republik Indonesia tingkat Desa Sempan!\n\nJadikan momentum Hari Kemerdekaan sebagai ajang mempererat silaturahmi, menumbuhkan sportivitas, serta melahirkan pecatur-pecatur terbaik Desa Sempan.\n\n📌 *Informasi Turnamen*\n💰 *Biaya Pendaftaran:* Rp20.000/orang\n\n📅 *Technical Meeting*\n🗓️ Minggu, 9 Agustus 2026\n📍 Toko Iwan Yesi\n\n♟️ *Pelaksanaan Turnamen*\n🗓️ Senin, 10 Agustus 2026\n📍 Toko Iwan Yesi\n\n📞 *Contact Person*\n👤 Misdar : *0852-7329-2468*\n👤 Pak Doni : *0811-7177-520*\n\nMari buktikan kemampuan terbaikmu di atas papan catur dengan menjunjung tinggi sportivitas, kejujuran, dan rasa saling menghormati. Karena setiap langkah yang tepat adalah awal menuju kemenangan.\n\n*"Berpikir, Berjuang, Berprestasi!"* 🇮🇩\n\n#TurnamenCatur #HUTRI81 #DesaSempan #CaturIndonesia #Sportivitas #BerpikirBerjuangBerprestasi #SemarakKemerdekaan #IndonesiaMaju', 'Umum', 'berita/01KZ82PEBEZ8SJPAY9R5XMBZ5H.jpeg', 'Admin Desa', '2026-08-03', 'published', 26, '2026-08-04 21:25:21', '2026-08-10 12:22:03'),
	(36, 'TURNAMEN GAPLE PHBN DESA SEMPAN 2026', 'turnamen-gaple-phbn-desa-sempan-2026', 'Siapkan strategi terbaikmu dan buktikan kekompakan tim dalam *Turnamen Gaple PHBN Desa Sempan* yang diselenggarakan dalam rangka memeriahkan *Hari Ulang Tahun ke-81 Kemerdekaan Republik Indonesia*.\n\nAjang ini bukan sekadar perlombaan, tetapi juga menjadi wadah mempererat silaturahmi, menjunjung tinggi sportivitas, serta menumbuhkan semangat kebersamaan di tengah masyarakat.\n\n📌 *Informasi Turnamen*\n📝 *Pendaftaran Dibuka:* 26 Juli 2026\n📝 *Pendaftaran Ditutup:* 7 Agustus 2026\n🎮 *Pertandingan Dimulai:* 10 Agustus 2026\n📍 *Tempat:* Balai Desa Sempan\n\n👥 *Peserta Terbatas:* 64 Tim\n💰 *Biaya Pendaftaran:* Rp100.000/Tim\n\n🏆 *Hadiah Juara*\n🥇 Juara 1 : *Rp2.800.000 + Trofi*\n🥈 Juara 2 : *Rp1.700.000 + Trofi*\n🥉 Juara 3 : *Rp1.000.000 + Trofi*\n⭐ Juara 4 : *Rp500.000 + Trofi*\n\n📞 *Pendaftaran & Informasi*\n*Yudi* – *0852-7328-4106*\n\nMari ramaikan peringatan HUT RI ke-81 dengan semangat kompetisi yang sehat, penuh strategi, dan tetap menjunjung tinggi nilai persaudaraan. Tunjukkan kemampuan terbaikmu, raih prestasi, dan jadilah juara!\n\n*"Adu Strategi, Raih Prestasi!"* 🇮🇩\n\n#TurnamenGaple #HUTRI81 #PHBNDesaSempan #DesaSempan #Gaple #Sportivitas #AduStrategiRaihPrestasi #IndonesiaBerdaulatAdilDanMakmur #SemarakKemerdekaan', 'Umum', 'berita/01KZ82T6VNS24XT9CVTYM7NGH7.jpeg', 'Admin Desa', '2026-08-03', 'published', 29, '2026-08-04 21:27:24', '2026-08-10 01:50:56'),
	(37, 'SUDAH LULUS SMA? JANGAN BERHENTI BERMIMPI, LANJUTKAN LANGKAHMU MENUJU MASA DEPAN CERAH!', 'sudah-lulus-sma-jangan-berhenti-bermimpi-lanjutkan-langkahmu-menuju-masa-depan-cerah', '\n📢 PENERIMAAN MAHASASISWA BARU (PMB)\nTAHUN AKADEMIK 2026/2027 RESMI DIBUKA!\n\n🏫 *Transformasi dari Akademi Komunitas Dharma Bhakti Bangka (AK DBB) Program Diploma Dua (D2) Menjadi Akademi Bisnis Dharma Indonesia (ABDI) Program Sarjana Terapan (D4)✨ *\n\nHadir dengan semangat baru untuk memberikan pendidikan tinggi yang lebih berkualitas, relevan dengan kebutuhan industri, serta menghasilkan lulusan yang profesional dan siap kerja.\n\nAkademi Bisnis Dharma Indonesia (ABDI) \n🎓 Program Sarjana Terapan (D4)\n📚 Program Studi Bisnis dan Manajemen Ritel\n\nSK Pendirian PT dari Kemendiksaintek Nomor: 717/B/O/2026\nTerakreditasi BAN-PT\n\n💬 Motto ABDI\n"Kuliah Berkualitas, Biaya Terjangkau, Siap Kerja."\n\n🌟 Mengapa Memilih ABDI?\n✅ Program Sarjana Terapan (D4) yang berorientasi pada dunia kerja dan dunia usaha.\n✅ Pembelajaran aplikatif yang mengikuti perkembangan bisnis dan industri ritel.\n✅ Didukung dosen yang kompeten dan berpengalaman.\n✅ Lulusan dipersiapkan menjadi tenaga profesional dan wirausahawan yang siap bersaing.\n\n🕘 Pilihan Kelas Fleksibel\n\n📖 Kelas Pagi – Cocok bagi mahasiswa yang ingin fokus kuliah.\n🌙 Kelas Sore – Pilihan tepat bagi yang bekerja atau memiliki aktivitas lainnya.\n\n 🎁 KESEMPATAN ISTIMEWA UNTUK CALON MAHASISWA!\n\n🎓 BEASISWA PENUH 100% (GRATIS KULIAH)\nBagi calon mahasiswa dari keluarga kurang mampu yang memenuhi persyaratan.\n\n💰 Biaya Kuliah Jalur Reguler/Mandiri Sangat Terjangkau\nCukup Rp1.200.000,- per semester.\n\n📍 Alamat Kampus\nAkademi Bisnis Dharma Indonesia (ABDI)\nJl. KH. Agus Salim No. 10, Air Ruai, Pemali, Bangka\nProvinsi Kepulauan Bangka Belitung\n\n📲 Informasi & Pendaftaran\n📞 Admin 1 (WA): 0851-7961-2058\n📞 Admin 2 (WA): 0831-2572-1354\n\n📝 Pendaftaran Online\nhttps://forms.gle/kmprTCigsgiZsagN9\n\n⏳ Kuota Mahasiswa Baru Terbatas!\nSegera daftarkan diri Anda dan raih kesempatan memperoleh pendidikan tinggi berkualitas dengan biaya yang terjangkau.\n\n✨ Bersama ABDI, wujudkan masa depan yang lebih cerah dan jadilah lulusan yang kompeten, profesional, serta siap menghadapi dunia kerja dan dunia bisnis.\n\n🎓 *AKADEMI BISNIS DHARMA INDONESIA (ABDI)\nTransformasi dari Akademi Komunitas Dharma Bhakti Bangka\n\n"Kuliah Berkualitas, Biaya Terjangkau, Siap Kerja."\n\n#PMB2026 #PMB2027 #AkademiBisnisDharmaIndonesia #ABDI #TransformasiAKDBB #BisnisDanManajemenRitel #KuliahBangka #KuliahBangkaBelitung #SarjanaTerapan #BeasiswaKuliah #KuliahSiapKerja', 'Umum', 'berita/01KZ832GMPAFHTX5694P2B8J50.jpeg', 'Admin Desa', '2026-08-05', 'published', 31, '2026-08-04 21:31:57', '2026-08-10 06:37:19'),
	(38, 'Sobat Desa, sudah tahu belum?', 'sobat-desa-sudah-tahu-belum', 'Masih bingung soal desil, bansos, DTSEN, PKH/BPNT, atau status penerima bantuan sosial?🤔\n\nYuk, simak informasi pada slide berikut untuk mendapatkan penjelasan yang benar dan terpercaya. Informasi ini penting agar masyarakat lebih memahami proses pendataan dan penyaluran bantuan sosial.\n\n📖 Baca sampai selesai agar tidak salah paham dan tidak mudah termakan informasi yang belum tentu benar.\n\n#InformasiBansos #DTSEN #SIKSNG #PKH #BPNT #Desil #PemerintahDesa #PelayananMasyarakat #BansosTepatSasaran', 'Umum', 'berita/01KZ838H6W92BGJD4Z1YCF1C5M.jpeg', 'Admin Desa', '2026-08-04', 'published', 25, '2026-08-04 21:35:14', '2026-08-09 20:23:07'),
	(39, 'Pengabdian Masyarakat Tingkat Jurusan di Desa Sempan', 'pengabdian-masyarakat-tingkat-jurusan-di-desa-sempan', 'Pemerintah Desa Sempan menyambut baik kegiatan **Pengabdian Masyarakat Tingkat Jurusan** dengan tema *“Pendampingan Masyarakat dalam Penyusunan Profil Infrastruktur Desa Berbasis Partisipatif”*.\n\nKegiatan ini menjadi ruang kolaborasi antara akademisi dan masyarakat dalam menggali potensi, kebutuhan, serta kondisi infrastruktur desa secara partisipatif. 🤝🏡\n\nSemoga kegiatan ini dapat memberikan manfaat nyata bagi Desa Sempan serta menjadi langkah positif dalam mendukung **perencanaan pembangunan desa yang lebih tepat, partisipatif, dan berkelanjutan.**\n\nTerima kasih kepada seluruh tim pengabdian dan masyarakat Desa Sempan atas partisipasi dan kerja samanya. 🙏✨\n\n#DesaSempan #PengabdianMasyarakat #PembangunanDesa #InfrastrukturDesa #DesaBerbasisPartisipatif #Kolaborasi #DesaMaju #KabupatenBangka', 'Kegiatan', 'berita/01KZMTJDK479V3JXP1FDSNA9BP.jpg', 'Admin Desa', '2026-08-07', 'published', 12, '2026-08-09 20:13:28', '2026-08-10 10:02:48'),
	(40, 'LOWONGAN PEKERJAAN PT.GML ', 'lowongan-pekerjaan-ptgml', 'Lowongan pekerjaan sebagai posisi Tenaga Kerja  Panen', 'Pengumuman', 'berita/01KZMTQA02QJTTWXYC1RDHAHW8.jpg', 'Admin Desa', '2026-08-10', 'published', 11, '2026-08-09 20:16:08', '2026-08-10 03:55:15');

-- Dumping structure for table desr8564_sempan.cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.cache: ~2 rows (approximately)
DELETE FROM `cache`;
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('sempan-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0', 'i:1;', 1786432458),
	('sempan-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0:timer', 'i:1786432458;', 1786432458);

-- Dumping structure for table desr8564_sempan.cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.cache_locks: ~0 rows (approximately)
DELETE FROM `cache_locks`;

-- Dumping structure for table desr8564_sempan.dokumen_ppid
DROP TABLE IF EXISTS `dokumen_ppid`;
CREATE TABLE IF NOT EXISTS `dokumen_ppid` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `kategori` enum('peraturan','keuangan','perencanaan','lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lainnya',
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` int NOT NULL,
  `downloads_count` int NOT NULL DEFAULT '0',
  `tanggal_upload` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumen_ppid_kategori_index` (`kategori`),
  KEY `dokumen_ppid_tanggal_upload_index` (`tanggal_upload`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.dokumen_ppid: ~0 rows (approximately)
DELETE FROM `dokumen_ppid`;

-- Dumping structure for table desr8564_sempan.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.failed_jobs: ~0 rows (approximately)
DELETE FROM `failed_jobs`;

-- Dumping structure for table desr8564_sempan.galleries
DROP TABLE IF EXISTS `galleries`;
CREATE TABLE IF NOT EXISTS `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.galleries: ~7 rows (approximately)
DELETE FROM `galleries`;
INSERT INTO `galleries` (`id`, `title`, `image_url`, `category`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
	(2, 'Alat Tangki Semprot RT ', 'gallery/01KD4ZP6QK8GKZGNBD10XQJP89.jpeg', 'Pemerintahan', 'Pemberian Tangki Semprot kepada 8 RT ', 1, 2, '2025-12-15 19:28:57', '2025-12-22 23:52:59'),
	(3, 'Panen Raya Terong Kelompok Tani Ketapang', 'gallery/01KYRQD44GBFCQQ9JWCRBJJWXK.jpg', 'Pemberdayaan', 'Hasil panen kegiatan Ketahanan Pangan Kelompok Tani', 1, 3, '2025-12-15 19:28:57', '2026-07-29 22:20:00'),
	(4, 'Posyandu Balita', 'gallery/01KYS15S85FBBDZMHBDTEX2ERD.jpeg', 'Kesehatan', 'Pemeriksaan kesehatan rutin untuk balita dan lansia di desa.', 1, 4, '2025-12-15 19:28:57', '2026-07-30 01:10:10'),
	(5, 'Pelatihan Desa', 'gallery/01KYRR0NMAECNJD0D0A1FV6E2T.jpeg', 'Pemberdayaan', 'Pelatihan Ketahanan Pangan Ternak Sapi', 1, 5, '2025-12-15 19:28:57', '2026-07-29 22:30:05'),
	(6, 'Penyaluran Bantuan Sosial BLT', 'gallery/01KYRQ3NKHY99EDVVG1TZVF4F9.jpg', 'Sosial', 'Penyaluran bantuan sosial kepada warga yang membutuhkan.', 1, 6, '2025-12-15 19:28:57', '2026-07-29 22:22:27'),
	(7, 'Festival Budaya Desa', 'gallery/01KYRPRRS778GQTJYV03PKA9K0.jpeg', 'Budaya', 'Pagelaran seni dan budaya tahunan desa.', 1, 7, '2025-12-15 19:28:57', '2026-07-29 22:08:18'),
	(8, 'Peningkatan Jalan Pembangunan Pemungkiman Jalan Desa', 'gallery/01KYRQQKKHZ5C2PVXD23DE0H5Z.jpeg', 'Pembangunan ', 'Proses pengaspalan jalan utama desa untuk memperlancar akses.', 1, 8, '2025-12-15 19:28:57', '2026-07-29 22:26:17');

-- Dumping structure for table desr8564_sempan.infographics
DROP TABLE IF EXISTS `infographics`;
CREATE TABLE IF NOT EXISTS `infographics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `population_total` int unsigned DEFAULT NULL,
  `male_total` int unsigned DEFAULT NULL,
  `female_total` int unsigned DEFAULT NULL,
  `households_total` int unsigned DEFAULT NULL,
  `avg_people_per_household` double DEFAULT NULL,
  `area_total` int unsigned DEFAULT NULL,
  `area_sawah` int unsigned DEFAULT NULL,
  `area_lainnya` int unsigned DEFAULT NULL,
  `dusun_total` int unsigned DEFAULT NULL,
  `rw_total` int unsigned DEFAULT NULL,
  `rt_total` int unsigned DEFAULT NULL,
  `age_0_14` int unsigned DEFAULT NULL,
  `age_15_64` int unsigned DEFAULT NULL,
  `age_65_plus` int unsigned DEFAULT NULL,
  `edu_sd` int unsigned DEFAULT NULL,
  `edu_smp` int unsigned DEFAULT NULL,
  `edu_sma` int unsigned DEFAULT NULL,
  `edu_d3` int unsigned DEFAULT NULL,
  `edu_s1` int unsigned DEFAULT NULL,
  `edu_s2_s3` int unsigned DEFAULT NULL,
  `occ_petani` int unsigned DEFAULT NULL,
  `occ_wiraswasta` int unsigned DEFAULT NULL,
  `occ_pns` int unsigned DEFAULT NULL,
  `occ_buruh` int unsigned DEFAULT NULL,
  `occ_lainnya` int unsigned DEFAULT NULL,
  `religion_islam` int unsigned DEFAULT NULL,
  `religion_kristen` int unsigned DEFAULT NULL,
  `religion_katolik` int unsigned DEFAULT NULL,
  `religion_hindu` int unsigned DEFAULT NULL,
  `religion_buddha` int unsigned DEFAULT NULL,
  `status_belum_kawin` int unsigned DEFAULT NULL,
  `status_kawin` int unsigned DEFAULT NULL,
  `status_cerai_hidup` int unsigned DEFAULT NULL,
  `status_cerai_mati` int unsigned DEFAULT NULL,
  `blood_a` int unsigned DEFAULT NULL,
  `blood_b` int unsigned DEFAULT NULL,
  `blood_ab` int unsigned DEFAULT NULL,
  `blood_o` int unsigned DEFAULT NULL,
  `blood_unknown` int unsigned DEFAULT NULL,
  `fac_school` int unsigned DEFAULT NULL,
  `fac_puskesmas` int unsigned DEFAULT NULL,
  `fac_masjid` int unsigned DEFAULT NULL,
  `fac_toko` int unsigned DEFAULT NULL,
  `fac_lapangan` int unsigned DEFAULT NULL,
  `fac_perpustakaan` int unsigned DEFAULT NULL,
  `fac_pasar` int unsigned DEFAULT NULL,
  `fac_balai_desa` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.infographics: ~1 rows (approximately)
DELETE FROM `infographics`;
INSERT INTO `infographics` (`id`, `hero_title`, `hero_subtitle`, `hero_image_url`, `population_total`, `male_total`, `female_total`, `households_total`, `avg_people_per_household`, `area_total`, `area_sawah`, `area_lainnya`, `dusun_total`, `rw_total`, `rt_total`, `age_0_14`, `age_15_64`, `age_65_plus`, `edu_sd`, `edu_smp`, `edu_sma`, `edu_d3`, `edu_s1`, `edu_s2_s3`, `occ_petani`, `occ_wiraswasta`, `occ_pns`, `occ_buruh`, `occ_lainnya`, `religion_islam`, `religion_kristen`, `religion_katolik`, `religion_hindu`, `religion_buddha`, `status_belum_kawin`, `status_kawin`, `status_cerai_hidup`, `status_cerai_mati`, `blood_a`, `blood_b`, `blood_ab`, `blood_o`, `blood_unknown`, `fac_school`, `fac_puskesmas`, `fac_masjid`, `fac_toko`, `fac_lapangan`, `fac_perpustakaan`, `fac_pasar`, `fac_balai_desa`, `created_at`, `updated_at`) VALUES
	(1, 'Infografis Desa Sempan', 'Data dan Statistik Desa dalam Bentuk Visual', NULL, 5420, 2750, 2670, 1250, 4.3, 5360, 3850, 967, 4, 0, 8, 1200, 3800, 420, 1850, 1420, 1350, 320, 420, 60, 2150, 980, 420, 850, 1020, 5200, 150, 50, 10, 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4, 1, 7, 45, 2, 1, 1, 1, '2025-12-15 19:41:12', '2025-12-23 00:10:03');

-- Dumping structure for table desr8564_sempan.jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.jobs: ~0 rows (approximately)
DELETE FROM `jobs`;

-- Dumping structure for table desr8564_sempan.job_batches
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.job_batches: ~0 rows (approximately)
DELETE FROM `job_batches`;

-- Dumping structure for table desr8564_sempan.kategori_statistiks
DROP TABLE IF EXISTS `kategori_statistiks`;
CREATE TABLE IF NOT EXISTS `kategori_statistiks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_statistiks_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.kategori_statistiks: ~24 rows (approximately)
DELETE FROM `kategori_statistiks`;
INSERT INTO `kategori_statistiks` (`id`, `slug`, `nama`, `order`, `created_at`, `updated_at`) VALUES
	(1, 'penduduk', 'Penduduk', 1, NULL, NULL),
	(2, 'wilayah', 'Wilayah (Dusun / RT)', 2, NULL, NULL),
	(3, 'usia', 'Kelompok Usia', 3, NULL, NULL),
	(4, 'pendidikan', 'Tingkat Pendidikan', 4, NULL, NULL),
	(5, 'pekerjaan', 'Pekerjaan', 5, NULL, NULL),
	(6, 'agama', 'Agama', 6, NULL, NULL),
	(7, 'kewarganegaraan', 'Kewarganegaraan', 7, NULL, NULL),
	(8, 'cacat', 'Cacat Mental & Fisik', 8, NULL, NULL),
	(9, 'tenaga_kerja', 'Tenaga Kerja', 9, NULL, NULL),
	(10, 'lembaga_ekonomi', 'Ekonomi / Lembaga Ekonomi', 10, NULL, NULL),
	(11, 'kesehatan', 'Kesehatan & Gizi (Balita, Stunting, Ibu Hamil)', 11, NULL, NULL),
	(12, 'kemiskinan', 'Kemiskinan & Kesejahteraan', 12, NULL, NULL),
	(13, 'perumahan', 'Perumahan (Jenis Atap, Dinding, Lantai)', 13, NULL, NULL),
	(14, 'pertanian', 'Pertanian & Perkebunan', 14, NULL, NULL),
	(15, 'peternakan', 'Peternakan & Perikanan', 15, NULL, NULL),
	(16, 'pariwisata', 'Pariwisata (Destinasi Wisata)', 16, NULL, NULL),
	(17, 'bencana_alam', 'Bencana Alam', 17, NULL, NULL),
	(18, 'keamanan', 'Keamanan & Ketertiban', 18, NULL, NULL),
	(19, 'keagamaan', 'Fasilitas Keagamaan', 19, NULL, NULL),
	(20, 'infrastruktur', 'Infrastruktur Jalan', 20, NULL, NULL),
	(21, 'sosial', 'Kesejahteraan Sosial (Panti, Disabilitas)', 21, NULL, NULL),
	(22, 'umkm', 'UMKM (Usaha Mikro Kecil dan Menengah)', 22, NULL, NULL),
	(23, 'fasilitas_pendidikan', 'Fasilitas Pendidikan', 23, NULL, NULL),
	(24, 'fasilitas_kesehatan', 'Fasilitas Kesehatan', 24, NULL, NULL);

-- Dumping structure for table desr8564_sempan.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.migrations: ~30 rows (approximately)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2025_09_02_075243_add_two_factor_columns_to_users_table', 1),
	(5, '2025_12_03_134115_create_berita_table', 1),
	(6, '2025_12_03_134123_create_dokumen_ppid_table', 1),
	(7, '2025_12_05_040055_create_village_profiles_table', 2),
	(8, '2025_12_05_041231_create_village_histories_table', 2),
	(9, '2025_12_05_041250_create_village_visions_table', 2),
	(10, '2025_12_05_041321_create_village_missions_table', 2),
	(11, '2025_12_05_041412_create_village_boundaries_table', 2),
	(12, '2025_12_05_041458_create_village_officials_table', 2),
	(13, '2025_12_05_140003_add_village_vision_id_to_village_missions_table', 3),
	(14, '2025_12_09_000000_create_infographics_table', 4),
	(15, '2025_12_09_035206_make_infographics_columns_nullable', 5),
	(16, '2025_12_09_035545_create_village_stats_table', 6),
	(17, '2025_12_10_032836_create_public_documents_table', 7),
	(18, '2025_12_11_015640_create_site_settings_table', 8),
	(19, '2025_12_12_092344_create_galleries_table', 9),
	(20, '2025_12_14_084856_change_description_to_text_in_village_officials_table', 10),
	(21, '2026_07_28_000000_create_publikasi_desa_cantiks_table', 11),
	(22, '2026_07_28_000001_create_statistik_kependudukans_table', 11),
	(23, '2026_07_28_000002_add_whatsapp_url_to_site_settings_table', 11),
	(24, '2026_08_11_015818_create_kategori_statistiks_table', 12),
	(25, '2026_08_11_015829_create_statistik_kependudukan_files_table', 12),
	(26, '2026_08_11_031500_fix_village_stats_signed_integers', 13),
	(27, '2026_08_11_040000_add_file_path_to_village_stats_table', 14),
	(28, '2026_08_11_042057_restructure_village_stats_table', 15),
	(29, '2026_08_11_043414_add_year_to_village_stats_table', 16),
	(30, '2026_08_11_070136_modify_unique_constraint_on_village_stats', 17);

-- Dumping structure for table desr8564_sempan.password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.password_reset_tokens: ~0 rows (approximately)
DELETE FROM `password_reset_tokens`;

-- Dumping structure for table desr8564_sempan.public_documents
DROP TABLE IF EXISTS `public_documents`;
CREATE TABLE IF NOT EXISTS `public_documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `published_date` date NOT NULL,
  `download_count` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.public_documents: ~3 rows (approximately)
DELETE FROM `public_documents`;
INSERT INTO `public_documents` (`id`, `title`, `description`, `category`, `file_path`, `published_date`, `download_count`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'PERDES', 'Perdes APBDes 2025', 'Peraturan Desa', 'public-documents/6. Perdes APBDES AWAL 2025.pdf', '2025-12-23', 114, 1, '2025-12-22 23:56:36', '2026-08-10 11:11:45'),
	(2, 'PERKADES', 'Belanja Pegawai Bersifat Mengikat', 'Peraturan Desa', 'public-documents/1. Belanja Pegawai Bersifat Mengikat.pdf', '2025-01-06', 101, 1, '2025-12-29 22:35:58', '2026-08-10 11:19:35'),
	(3, 'LPPD', 'Laporan Pertanggungjawaban Kepala Desa', 'Laporan Keuangan', 'public-documents/2. Perdes LPPD Pertanggungjawaban.pdf', '2025-01-06', 100, 1, '2025-12-29 22:38:43', '2026-08-10 10:30:53');

-- Dumping structure for table desr8564_sempan.publikasi_desa_cantiks
DROP TABLE IF EXISTS `publikasi_desa_cantiks`;
CREATE TABLE IF NOT EXISTS `publikasi_desa_cantiks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jadwal_rilis` date DEFAULT NULL,
  `status_rilis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sudah Rilis',
  `file_publikasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `download_count` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.publikasi_desa_cantiks: ~2 rows (approximately)
DELETE FROM `publikasi_desa_cantiks`;
INSERT INTO `publikasi_desa_cantiks` (`id`, `judul`, `cover`, `jadwal_rilis`, `status_rilis`, `file_publikasi`, `deskripsi`, `download_count`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Statistik Desa Sempan 2025', 'publikasi/covers/01KZPKD0GDYRSNTYP540C9GH2R.png', '2026-08-10', 'Sudah Rilis', 'publikasi/files/PUBLIKASI STATISTIK DESA SEMPAN.pdf', 'Publikasi data profil desa', 1, 1, '2026-08-10 12:46:40', '2026-08-10 19:26:37'),
	(2, 'Publikasi Potensi Desa Sempan 2025', 'publikasi/covers/01KZPKEM6A5H1Q7JYAPV4TCXE5.png', '2026-08-10', 'Sudah Rilis', 'publikasi/files/Publikasi Potensi Desa Sempan.pdf', 'Publikasi data potensi desa 2025', 0, 1, '2026-08-10 12:47:33', '2026-08-10 12:47:33');

-- Dumping structure for table desr8564_sempan.sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.sessions: ~1 rows (approximately)
DELETE FROM `sessions`;
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('E1zlk3TAYE6Y8sTNXYM8UPL668Uo2oLBr2lf9hmu', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'YTo4OntzOjY6Il90b2tlbiI7czo0MDoicjJJdXRDZXFyclRac3ptbVdqVDFRWGJ4b3NocTJ1UmRncFRSZXBaTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi92aWxsYWdlLXN0YXRzIjtzOjU6InJvdXRlIjtzOjQ0OiJmaWxhbWVudC5hZG1pbi5yZXNvdXJjZXMudmlsbGFnZS1zdGF0cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjYwOiIkMnkkMTIkWkVTWWc4NHhHNkRTM3ljTXhkZENYdU1pb21hUVRaNVBmQnNLM3FNekZPRmk1V2p0eDgueEMiO3M6NjoidGFibGVzIjthOjk6e3M6NDA6IjZiZmVjNjdjMWFmN2UxODg3MjZjMGY3ODg0OTRlYWIwX2NvbHVtbnMiO2E6NDp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjg6ImNhdGVnb3J5IjtzOjU6ImxhYmVsIjtzOjEzOiJLYXRlZ29yaSBEYXRhIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJ5ZWFyIjtzOjU6ImxhYmVsIjtzOjU6IlRhaHVuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo5OiJmaWxlX3BhdGgiO3M6NToibGFiZWwiO3M6MTA6IkZpbGUgRXhjZWwiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjY6IkRpYnVhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fX1zOjQwOiI4ZDc3MDkxMzVhNzM1NjI1MGQyMjZhMzQwNTk2YmFkNF9jb2x1bW5zIjthOjc6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoiaGVyb19pbWFnZV91cmwiO3M6NToibGFiZWwiO3M6NjoiR2FtYmFyIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiaGVyb190aXRsZSI7czo1OiJsYWJlbCI7czo1OiJKdWR1bCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTY6InBvcHVsYXRpb25fdG90YWwiO3M6NToibGFiZWwiO3M6ODoiUGVuZHVkdWsiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjE2OiJob3VzZWhvbGRzX3RvdGFsIjtzOjU6ImxhYmVsIjtzOjI6IktLIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiYXJlYV90b3RhbCI7czo1OiJsYWJlbCI7czo5OiJMdWFzIChIYSkiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjExOiJkdXN1bl90b3RhbCI7czo1OiJsYWJlbCI7czo1OiJEdXN1biI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjY7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6InVwZGF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTA6IlVwZGF0ZWQgYXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO319czo0MToiNmJmZWM2N2MxYWY3ZTE4ODcyNmMwZjc4ODQ5NGVhYjBfcGVyX3BhZ2UiO3M6MjoiNTAiO3M6NDA6ImIyZWJlZTZhZTkzNDM4ZmI2ZDdjNDViYzAyNGU5ZDFiX2NvbHVtbnMiO2E6ODp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6ImNvdmVyIjtzOjU6ImxhYmVsIjtzOjU6IkNvdmVyIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo1OiJqdWR1bCI7czo1OiJsYWJlbCI7czoxNToiSnVkdWwgUHVibGlrYXNpIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMjoiamFkd2FsX3JpbGlzIjtzOjU6ImxhYmVsIjtzOjEyOiJKYWR3YWwgUmlsaXMiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJzdGF0dXNfcmlsaXMiO3M6NToibGFiZWwiO3M6MTI6IlN0YXR1cyBSaWxpcyI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTQ6ImZpbGVfcHVibGlrYXNpIjtzOjU6ImxhYmVsIjtzOjE0OiJGaWxlIFB1Ymxpa2FzaSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6OToiaXNfYWN0aXZlIjtzOjU6ImxhYmVsIjtzOjU6IkFrdGlmIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoiZG93bmxvYWRfY291bnQiO3M6NToibGFiZWwiO3M6NzoiVW5kdWhhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjc7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImNyZWF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTA6IkNyZWF0ZWQgYXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO319czo0MDoiNzljZTI2OTFlMTk5MmU4YTU5MzUwNDc2NTg5NjgwZDVfY29sdW1ucyI7YTozOntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NToidGFodW4iO3M6NToibGFiZWwiO3M6NToiVGFodW4iO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEzOiJrYXRlZ29yaV9zbHVnIjtzOjU6ImxhYmVsIjtzOjg6IkthdGVnb3JpIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMzoiRGl1cGxvYWQgUGFkYSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO319czo0MDoiOGU4MWRkNDMyNTgyMjg3YTIzM2QxZDY0MWIwYWI5MGVfY29sdW1ucyI7YTozOntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoibmFtYSI7czo1OiJsYWJlbCI7czo0OiJOYW1hIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJzbHVnIjtzOjU6ImxhYmVsIjtzOjQ6IlNsdWciO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6Im9yZGVyIjtzOjU6ImxhYmVsIjtzOjU6Ik9yZGVyIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fX1zOjQwOiIyNDI2MGY4MzdmYmVmZGNlMzE3NTE5MWZlYWI0ODAyNF9jb2x1bW5zIjthOjY6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo1OiJ0YWh1biI7czo1OiJsYWJlbCI7czo1OiJUYWh1biI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjE7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6ODoia2F0ZWdvcmkiO3M6NToibGFiZWwiO3M6ODoiS2F0ZWdvcmkiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6ImxhYmVsIjtzOjU6ImxhYmVsIjtzOjE3OiJOYW1hIEl0ZW0gLyBMYWJlbCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTE6Imp1bWxhaF9sYWtpIjtzOjU6ImxhYmVsIjtzOjk6Ikxha2ktbGFraSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjQ7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTY6Imp1bWxhaF9wZXJlbXB1YW4iO3M6NToibGFiZWwiO3M6OToiUGVyZW1wdWFuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMjoianVtbGFoX3RvdGFsIjtzOjU6ImxhYmVsIjtzOjEyOiJUb3RhbCAvIFVuaXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9fXM6NDA6IjY2ZTUwNjViODEwODVlZmRlMDEwNjM5MTY1YjQ3MTlmX2NvbHVtbnMiO2E6Njp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InRpdGxlIjtzOjU6ImxhYmVsIjtzOjEzOiJKdWR1bCBEb2t1bWVuIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo4OiJjYXRlZ29yeSI7czo1OiJsYWJlbCI7czo4OiJLYXRlZ29yaSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTQ6InB1Ymxpc2hlZF9kYXRlIjtzOjU6ImxhYmVsIjtzOjE3OiJUYW5nZ2FsIFB1Ymxpa2FzaSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjM7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6OToiaXNfYWN0aXZlIjtzOjU6ImxhYmVsIjtzOjU6IkFrdGlmIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNDoiZG93bmxvYWRfY291bnQiO3M6NToibGFiZWwiO3M6NzoiVW5kdWhhbiI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjU7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MTA6ImNyZWF0ZWRfYXQiO3M6NToibGFiZWwiO3M6MTA6IkNyZWF0ZWQgYXQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjowO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjoxO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7YjoxO319czo0MToiOGU4MWRkNDMyNTgyMjg3YTIzM2QxZDY0MWIwYWI5MGVfcGVyX3BhZ2UiO3M6MjoiNTAiO31zOjg6ImZpbGFtZW50IjthOjA6e319', 1786432411);

-- Dumping structure for table desr8564_sempan.site_settings
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Desa Sempan',
  `site_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_description` text COLLATE utf8mb4_unicode_ci,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `working_hours_monday_thursday` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '08:00 - 15:00 WIB',
  `working_hours_friday` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '08:00 - 11:00 WIB',
  `working_hours_saturday_sunday` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tutup',
  `copyright_year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2024',
  `copyright_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Desa Sempan. All Rights Reserved.',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.site_settings: ~1 rows (approximately)
DELETE FROM `site_settings`;
INSERT INTO `site_settings` (`id`, `site_name`, `site_logo`, `site_description`, `facebook_url`, `instagram_url`, `whatsapp_url`, `twitter_url`, `youtube_url`, `email`, `phone`, `address`, `working_hours_monday_thursday`, `working_hours_friday`, `working_hours_saturday_sunday`, `copyright_year`, `copyright_text`, `created_at`, `updated_at`) VALUES
	(1, 'Desa Sempan', 'site-settings/LOGO SEMPAN.jpg', NULL, 'https://www.facebook.com/pemdes.sempan', 'https://www.instagram.com/pemdessempan/', NULL, NULL, NULL, 'pemerintahsempan@gmail.com', '0853-8169-2763', 'Jl. Sinar Raya RT 001 Dusun Sinar Raya Desa Sempan Kec.Pemali Kab.Bangka', '08:00 - 15:30 WIB', '08:00 - 11:00 WIB', 'Tutup', '2025', 'Desa Sempan. All Rights Reserved.', '2025-12-23 00:02:49', '2026-07-29 21:59:34');

-- Dumping structure for table desr8564_sempan.statistik_kependudukans
DROP TABLE IF EXISTS `statistik_kependudukans`;
CREATE TABLE IF NOT EXISTS `statistik_kependudukans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun` int NOT NULL DEFAULT '2026',
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_laki` int NOT NULL DEFAULT '0',
  `jumlah_perempuan` int NOT NULL DEFAULT '0',
  `jumlah_total` int NOT NULL DEFAULT '0',
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.statistik_kependudukans: ~80 rows (approximately)
DELETE FROM `statistik_kependudukans`;
INSERT INTO `statistik_kependudukans` (`id`, `tahun`, `kategori`, `label`, `sub_label`, `jumlah_laki`, `jumlah_perempuan`, `jumlah_total`, `order`, `created_at`, `updated_at`) VALUES
	(1, 2025, 'wilayah', 'Dusun Sinar Raya', '001, 002', 2047, 1847, 8, 1, '2026-07-29 22:38:08', '2026-08-04 19:37:37'),
	(2, 2025, 'penduduk', 'Jumlah Penduduk Menurut Jenis Kelamin Tahun 2025', NULL, 2047, 1847, 3894, 1, '2026-08-04 19:34:09', '2026-08-04 19:36:21'),
	(3, 2025, 'wilayah', 'Dusun Pusaka Jaya', '004, 007', 0, 0, 0, 2, '2026-08-04 19:38:23', '2026-08-04 19:38:23'),
	(4, 2025, 'wilayah', 'Dusun Nek Gelong', '003, 005', 0, 0, 0, 3, '2026-08-04 19:39:07', '2026-08-04 19:39:07'),
	(5, 2025, 'wilayah', 'Dusun Selendang Jaya', '006, 008', 0, 0, 0, 4, '2026-08-04 19:39:27', '2026-08-04 19:39:47'),
	(6, 2026, 'penduduk', 'Jumlah Penduduk Menurut Jenis Kelamin Tahun 2026', NULL, 0, 0, 0, 0, '2026-08-04 20:06:01', '2026-08-04 20:06:01'),
	(7, 2023, 'pendidikan', 'Tamat SD / Sederajat', NULL, 383, 440, 823, 1, '2026-08-04 20:13:15', '2026-08-04 20:26:33'),
	(8, 2023, 'pendidikan', 'Tamat SMP / Sederajat', NULL, 211, 170, 381, 2, '2026-08-04 20:15:14', '2026-08-04 20:26:48'),
	(9, 2023, 'pendidikan', 'Tamat SMA / Sederajat', NULL, 576, 392, 968, 3, '2026-08-04 20:15:52', '2026-08-04 20:27:07'),
	(10, 2023, 'pendidikan', 'Tamat D-1 / Sederajat', NULL, 3, 1, 4, 4, '2026-08-04 20:16:17', '2026-08-04 20:27:25'),
	(11, 2023, 'pendidikan', 'Tamat D-2 / Sederajat', NULL, 1, 7, 8, 5, '2026-08-04 20:16:41', '2026-08-04 20:27:37'),
	(12, 2023, 'pendidikan', 'Tamat D-3 / Sederajat', NULL, 32, 32, 64, 5, '2026-08-04 20:16:58', '2026-08-04 20:28:28'),
	(13, 2023, 'pendidikan', 'Tamat S-1 / Sederajat', NULL, 59, 74, 133, 6, '2026-08-04 20:17:21', '2026-08-04 20:27:59'),
	(14, 2023, 'pendidikan', 'Tamat S-2 / Sederajat', NULL, 4, 1, 5, 7, '2026-08-04 20:17:43', '2026-08-04 20:28:43'),
	(15, 2023, 'pendidikan', 'Tamat SLB A', NULL, 1, 0, 1, 8, '2026-08-04 20:18:02', '2026-08-04 20:29:00'),
	(16, 2023, 'pekerjaan', 'PNS dan TNI/Polri', NULL, 0, 0, 82, 1, '2026-08-04 20:19:37', '2026-08-04 21:04:14'),
	(17, 2023, 'pekerjaan', 'Swasta', NULL, 0, 0, 272, 2, '2026-08-04 20:19:49', '2026-08-04 21:04:40'),
	(18, 2023, 'pekerjaan', 'Wiraswasta', NULL, 0, 0, 137, 3, '2026-08-04 20:20:03', '2026-08-04 21:04:54'),
	(19, 2023, 'pekerjaan', 'Petani/Buruh Tani/Nelayan', NULL, 0, 0, 101, 4, '2026-08-04 20:20:33', '2026-08-04 21:05:06'),
	(20, 2024, 'pekerjaan', 'PNS dan TNI/Polri', NULL, 0, 0, 82, 1, '2026-08-04 20:21:00', '2026-08-04 21:05:18'),
	(21, 2024, 'pekerjaan', 'Swasta', NULL, 0, 0, 273, 2, '2026-08-04 20:21:20', '2026-08-04 21:05:33'),
	(22, 2024, 'pekerjaan', 'Wiraswasta', NULL, 0, 0, 12, 3, '2026-08-04 20:21:39', '2026-08-04 21:05:45'),
	(23, 2024, 'pekerjaan', 'Petani/Buruh Tani/Nelayan', NULL, 0, 0, 101, 4, '2026-08-04 20:21:58', '2026-08-04 21:05:57'),
	(24, 2025, 'pekerjaan', 'PNS dan TNI/Polri', NULL, 0, 0, 82, 1, '2026-08-04 20:22:28', '2026-08-04 21:06:07'),
	(25, 2025, 'pekerjaan', 'Swasta', NULL, 0, 0, 273, 2, '2026-08-04 20:22:40', '2026-08-04 21:06:20'),
	(26, 2025, 'pekerjaan', 'Wiraswasta', NULL, 0, 0, 12, 3, '2026-08-04 20:22:52', '2026-08-04 21:06:32'),
	(27, 2025, 'pekerjaan', 'Petani/Buruh Tani/Nelayan', NULL, 0, 0, 101, 4, '2026-08-04 20:24:33', '2026-08-04 21:06:47'),
	(28, 2024, 'pendidikan', 'Tamat SD / Sederajat', NULL, 383, 440, 823, 1, '2026-08-04 20:29:48', '2026-08-04 20:29:48'),
	(29, 2024, 'pendidikan', 'Tamat SMP / Sederajat', NULL, 211, 170, 381, 2, '2026-08-04 20:30:03', '2026-08-04 20:30:42'),
	(30, 2024, 'pendidikan', 'Tamat SMA / Sederajat', NULL, 576, 392, 968, 3, '2026-08-04 20:30:23', '2026-08-04 20:31:17'),
	(31, 2024, 'pendidikan', 'Tamat D-1 / Sederajat', NULL, 3, 1, 4, 4, '2026-08-04 20:31:44', '2026-08-04 20:32:00'),
	(32, 2024, 'pendidikan', 'Tamat D-2 / Sederajat', NULL, 1, 7, 8, 5, '2026-08-04 20:32:30', '2026-08-04 20:32:30'),
	(33, 2024, 'pendidikan', 'Tamat D-3 / Sederajat', NULL, 32, 32, 64, 6, '2026-08-04 20:33:02', '2026-08-04 20:33:02'),
	(34, 2024, 'pendidikan', 'Tamat S-1 / Sederajat', NULL, 59, 74, 133, 7, '2026-08-04 20:33:46', '2026-08-04 20:33:46'),
	(35, 2024, 'pendidikan', 'Tamat S-2 / Sederajat', NULL, 4, 1, 5, 8, '2026-08-04 20:34:36', '2026-08-04 20:34:36'),
	(37, 2024, 'pendidikan', 'Tamat SLB A', NULL, 1, 0, 1, 10, '2026-08-04 20:35:21', '2026-08-04 20:35:21'),
	(38, 2025, 'pendidikan', 'Tamat SD / Sederajat', NULL, 343, 166, 509, 1, '2026-08-04 20:35:42', '2026-08-04 20:35:42'),
	(39, 2025, 'pendidikan', 'Tamat SMP / Sederajat', NULL, 213, 347, 560, 2, '2026-08-04 20:36:00', '2026-08-04 20:36:30'),
	(40, 2025, 'pendidikan', 'Tamat SMA / Sederajat', NULL, 657, 430, 1087, 3, '2026-08-04 20:36:18', '2026-08-04 20:36:41'),
	(41, 2025, 'pendidikan', 'Tamat D-1 / Sederajat', NULL, 5, 2, 7, 4, '2026-08-04 20:37:02', '2026-08-04 20:37:02'),
	(42, 2025, 'pendidikan', 'Tamat D-2 / Sederajat', NULL, 2, 7, 9, 5, '2026-08-04 20:37:19', '2026-08-04 20:37:19'),
	(43, 2025, 'pendidikan', 'Tamat D-3 / Sederajat', NULL, 29, 33, 62, 6, '2026-08-04 20:37:35', '2026-08-04 20:37:35'),
	(44, 2025, 'pendidikan', 'Tamat S-1 / Sederajat', NULL, 77, 106, 183, 7, '2026-08-04 20:38:14', '2026-08-04 20:39:21'),
	(45, 2025, 'pendidikan', 'Tamat S-2 / Sederajat', NULL, 4, 1, 5, 8, '2026-08-04 20:38:36', '2026-08-04 20:39:37'),
	(46, 2025, 'pendidikan', 'Tamat SLB A', NULL, 1, 0, 1, 9, '2026-08-04 20:38:50', '2026-08-04 20:39:46'),
	(47, 2023, 'agama', 'Katholik', NULL, 0, 0, 0, 3, '2026-08-04 20:42:44', '2026-08-04 20:43:28'),
	(48, 2023, 'agama', 'Kristen', NULL, 0, 0, 0, 2, '2026-08-04 20:43:14', '2026-08-04 20:43:14'),
	(49, 2023, 'agama', 'Hindu', NULL, 0, 0, 0, 4, '2026-08-04 20:45:59', '2026-08-04 20:45:59'),
	(50, 2023, 'agama', 'Budha', NULL, 0, 0, 0, 5, '2026-08-04 20:46:09', '2026-08-04 20:46:09'),
	(51, 2023, 'agama', 'Konghucu', NULL, 0, 0, 0, 6, '2026-08-04 20:46:24', '2026-08-04 20:46:24'),
	(52, 2023, 'agama', 'Kepercayaan Kepada Tuhan Yang Maha Esa', NULL, 0, 0, 0, 7, '2026-08-04 20:47:21', '2026-08-04 20:47:21'),
	(53, 2024, 'agama', 'Kristen', NULL, 0, 0, 0, 2, '2026-08-04 20:49:18', '2026-08-04 20:49:18'),
	(54, 2024, 'agama', 'Katholik', NULL, 0, 0, 0, 3, '2026-08-04 20:49:29', '2026-08-04 20:49:52'),
	(55, 2024, 'agama', 'Hindu', NULL, 0, 0, 0, 4, '2026-08-04 20:50:22', '2026-08-04 20:50:22'),
	(56, 2024, 'agama', 'Budha', NULL, 0, 0, 0, 5, '2026-08-04 20:50:35', '2026-08-04 20:50:35'),
	(57, 2024, 'agama', 'Konghucu', NULL, 0, 0, 0, 6, '2026-08-04 20:50:51', '2026-08-04 20:50:51'),
	(58, 2024, 'agama', 'Kepercayaan Kepada Tuhan Yang Maha Esa', NULL, 0, 0, 0, 7, '2026-08-04 20:51:18', '2026-08-04 20:51:18'),
	(59, 2025, 'agama', 'Kristen', NULL, 0, 0, 4, 2, '2026-08-04 20:51:43', '2026-08-04 20:51:43'),
	(60, 2025, 'agama', 'Katholik', NULL, 0, 0, 0, 3, '2026-08-04 20:52:01', '2026-08-04 20:52:01'),
	(61, 2025, 'agama', 'Hindu', NULL, 0, 0, 0, 4, '2026-08-04 20:52:11', '2026-08-04 20:52:11'),
	(62, 2025, 'agama', 'Budha', NULL, 0, 0, 0, 5, '2026-08-04 20:52:23', '2026-08-04 20:52:23'),
	(63, 2025, 'agama', 'Konghucu', NULL, 0, 0, 0, 6, '2026-08-04 20:52:35', '2026-08-04 20:52:35'),
	(64, 2026, 'agama', 'Kepercayaan Kepada Tuhan Yang Maha Esa', NULL, 0, 0, 0, 7, '2026-08-04 20:52:52', '2026-08-04 20:52:52'),
	(65, 2023, 'agama', 'Islam', NULL, 0, 0, 3878, 1, '2026-08-04 20:53:35', '2026-08-04 20:53:35'),
	(66, 2024, 'agama', 'Islam', NULL, 0, 0, 3861, 1, '2026-08-04 20:53:45', '2026-08-04 20:53:45'),
	(67, 2025, 'agama', 'Islam', NULL, 0, 0, 3890, 1, '2026-08-04 20:54:00', '2026-08-04 20:54:00'),
	(68, 2023, 'usia', '< 7 Tahun', NULL, 0, 0, 360, 1, '2026-08-04 20:54:53', '2026-08-04 20:54:53'),
	(69, 2023, 'usia', '7 - 18 Tahun', NULL, 0, 0, 844, 2, '2026-08-04 20:55:14', '2026-08-04 20:55:14'),
	(70, 2023, 'usia', '19 - 55 Tahun', NULL, 0, 0, 2221, 3, '2026-08-04 20:55:36', '2026-08-04 20:55:36'),
	(71, 2023, 'usia', '>= 56 Tahun', NULL, 0, 0, 453, 4, '2026-08-04 20:55:58', '2026-08-04 20:55:58'),
	(72, 2024, 'usia', '< 7 Tahun', NULL, 0, 0, 274, 1, '2026-08-04 20:56:15', '2026-08-04 20:56:15'),
	(73, 2024, 'usia', '7 - 18 Tahun', NULL, 0, 0, 822, 2, '2026-08-04 20:56:29', '2026-08-04 20:56:29'),
	(74, 2024, 'usia', '19 - 55 Tahun', NULL, 0, 0, 2269, 3, '2026-08-04 20:56:47', '2026-08-04 20:56:47'),
	(75, 2024, 'usia', '>= 56 Tahun', NULL, 0, 0, 496, 4, '2026-08-04 20:57:04', '2026-08-04 20:57:04'),
	(76, 2025, 'usia', '< 7 Tahun', NULL, 0, 0, 294, 1, '2026-08-04 20:57:17', '2026-08-04 20:57:17'),
	(77, 2025, 'usia', '7 - 18 Tahun', NULL, 0, 0, 829, 2, '2026-08-04 20:57:31', '2026-08-04 20:57:31'),
	(78, 2025, 'usia', '19 - 55 Tahun', NULL, 0, 0, 2287, 3, '2026-08-04 20:57:49', '2026-08-04 20:57:49'),
	(79, 2025, 'usia', '>= 56 Tahun', NULL, 0, 0, 490, 4, '2026-08-04 20:58:10', '2026-08-04 20:58:10'),
	(80, 2024, 'penduduk', 'Jumlah Penduduk Menurut Jenis Kelamin Tahun 2024', NULL, 2036, 1825, 3861, 1, '2026-08-04 21:00:18', '2026-08-04 21:01:30'),
	(81, 2023, 'penduduk', 'Jumlah Penduduk Menurut Jenis Kelamin Tahun 2023', NULL, 2045, 1833, 3878, 1, '2026-08-04 21:00:52', '2026-08-04 21:01:52');

-- Dumping structure for table desr8564_sempan.statistik_kependudukan_files
DROP TABLE IF EXISTS `statistik_kependudukan_files`;
CREATE TABLE IF NOT EXISTS `statistik_kependudukan_files` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tahun` int NOT NULL,
  `kategori_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.statistik_kependudukan_files: ~0 rows (approximately)
DELETE FROM `statistik_kependudukan_files`;

-- Dumping structure for table desr8564_sempan.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.users: ~2 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'admin', 'admin@mail.com', NULL, '$2y$12$ZESYg84xG6DS3ycMxddCXuMiomaQTZ5PfBsK3qMzFOFi5Wjtx8.xC', NULL, NULL, NULL, '2YhXzHVDG3bF7IPaTOZH8xraEULvkUhHbMHJImXcObnmLbqAwI2jnC2Vguqh', '2025-12-03 06:55:06', '2025-12-03 06:55:06'),
	(2, 'Admin', 'admin@sempan.test', NULL, '$2y$12$ZESYg84xG6DS3ycMxddCXuMiomaQTZ5PfBsK3qMzFOFi5Wjtx8.xC', NULL, NULL, NULL, 'jWQ6lp9lHh52xeS3FhYsEiGgjZCZtfMrcq4rL7g9VP3mcyLry2ZERyety91v', '2025-12-04 19:27:07', '2025-12-04 19:27:07');

-- Dumping structure for table desr8564_sempan.village_boundaries
DROP TABLE IF EXISTS `village_boundaries`;
CREATE TABLE IF NOT EXISTS `village_boundaries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `north` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `east` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `south` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `west` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.village_boundaries: ~1 rows (approximately)
DELETE FROM `village_boundaries`;
INSERT INTO `village_boundaries` (`id`, `north`, `east`, `south`, `west`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Desa Air Duren', 'Desa Kimak, Jada Bahrin', 'Desa Kayu Besi', 'Desa Mabat', 1, '2025-12-15 19:46:34', '2025-12-27 23:03:33');

-- Dumping structure for table desr8564_sempan.village_histories
DROP TABLE IF EXISTS `village_histories`;
CREATE TABLE IF NOT EXISTS `village_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `quote` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.village_histories: ~1 rows (approximately)
DELETE FROM `village_histories`;
INSERT INTO `village_histories` (`id`, `content`, `quote`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, '<p>Desa Sempan memiliki sejarah panjang yang berakar dari tradisi gotong royong masyarakatnya. Berawal dari pemukiman kecil para petani lada dan karet, desa ini tumbuh menjadi komunitas yang solid.</p><p>Nama "Sempan" konon diambil dari nama pohon besar yang dulu banyak tumbuh di wilayah ini dan menjadi tempat berteduh para musafir. Seiring berjalannya waktu, wilayah ini berkembang menjadi desa yang mandiri dengan tetap memegang teguh adat istiadat leluhur.</p><p>Hingga saat ini, Desa Sempan terus berbenah dan membangun, menyesuaikan diri dengan kemajuan zaman tanpa melupakan jati dirinya sebagai desa yang agamis dan berbudaya.</p>', 'Jasmerah: Jangan Sekali-kali Meninggalkan Sejarah', 1, '2025-12-15 19:46:34', '2025-12-15 19:46:34');

-- Dumping structure for table desr8564_sempan.village_missions
DROP TABLE IF EXISTS `village_missions`;
CREATE TABLE IF NOT EXISTS `village_missions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `mission` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `village_vision_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `village_missions_village_vision_id_foreign` (`village_vision_id`),
  CONSTRAINT `village_missions_village_vision_id_foreign` FOREIGN KEY (`village_vision_id`) REFERENCES `village_visions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.village_missions: ~5 rows (approximately)
DELETE FROM `village_missions`;
INSERT INTO `village_missions` (`id`, `mission`, `order`, `is_active`, `created_at`, `updated_at`, `village_vision_id`) VALUES
	(1, 'Mewujudkan pemerintahan desa yang jujur, transparan, dan akuntabel.', 1, 1, '2025-12-15 19:46:34', '2025-12-15 19:46:34', 1),
	(2, 'Meningkatkan kualitas sumber daya manusia melalui pendidikan dan kesehatan.', 2, 1, '2025-12-15 19:46:34', '2025-12-15 19:46:34', 1),
	(3, 'Mengembangkan potensi ekonomi desa berbasis pertanian dan UMKM.', 3, 1, '2025-12-15 19:46:34', '2025-12-15 19:46:34', 1),
	(4, 'Melestarikan nilai-nilai budaya dan kearifan lokal.', 4, 1, '2025-12-15 19:46:34', '2025-12-15 19:46:34', 1),
	(5, 'Meningkatkan pembangunan infrastruktur desa yang merata dan berkelanjutan.', 5, 1, '2025-12-15 19:46:34', '2025-12-15 19:46:34', 1);

-- Dumping structure for table desr8564_sempan.village_officials
DROP TABLE IF EXISTS `village_officials`;
CREATE TABLE IF NOT EXISTS `village_officials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position_type` enum('head','secretary','staff') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `description` text COLLATE utf8mb4_unicode_ci,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.village_officials: ~13 rows (approximately)
DELETE FROM `village_officials`;
INSERT INTO `village_officials` (`id`, `name`, `position`, `position_type`, `description`, `photo`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'SASTRAWAN', 'Kepala Desa', 'head', 'VISI\nMewujudkan Pemerintahan Desa yang bertanggung jawab, kreatif, transparan, berkarya indah, maju dan aman. (Bangkit Beriman)\n\nMISI\n1.	    Membentuk tata kelola Pemerintahan Desa yang disiplin dan profesional.\n2.	Menjalin sinergi / kerjasama antar instansi diluar desa maupun lembaga-lembaga, serta komunitas-komunitas bertujuan dalam pembangunan di Desa Sempan.\n3.	Memperkuat fungsi, LPM, FKPM, Kampung KB, Lembaga Adat, dll.\n4.	Menindak tegas perangkat desa yang melakukan penyimpangan dan pelanggaran peraturan perundang-undangan.\n5.	Mengembangkan Badan Usaha Milik Desa (BUMDES) sekaligus membuka lapangan pekerjaan bagi masyarakat.\n6.	Menjalankan program subsidi / bantuan bagi masyarakat secara adil dengan mengacu pada ketentuan kriteria dari pemerintahan dan basis desa ter-update.\n7.	Mengupayakan program penanggulangan dan pengelolaan sampah terpadu melalui program lingkungan hidup.\n8.	Mengadakan perbaikan dan normalisasi saluran air (selokan).\n9.	Mengadakan perbaikan serta membuka akses jalan baru menuju kebun milik masyarakat.\n10.	Mengupayakan sumber air bersih disetiap RT yang masih kesulitan air bersih.\n11.	Mendukung dan memfasilitasi pembentukan kelompok usaha bersama (KUBE) dibidang usaha budidaya, nelayan sungai, peternakan, pertanian, dan ekonomi kreatif.\n12.	Pemberdayaan dan pembinaan kepemudaan meliputi bidang kesehatan, olahraga, budaya, teknologi, melalui wadah karang taruna.\n13.	Membangkitakan semangat wirausaha dan membuka peluang usaha dikalangan pemuda/pemudi.\n14.	Mengadakan ruang komunikasi publik / dialog masyarakat dengan sistem keliling disetiap RT sebagai bentuk serapan informasi penguatan kapasitas serta tindak lanjut  \n         program kerja pemerintah desa.\n15.	Melegalitas aset lahan milik desa.\n16.	Meningkatkan pendapatan asli Desa.\n', 'village-officials/01KCDZY9TK91AGPKE1WM3Z44PH.jpg', 0, 1, '2025-12-14 01:34:25', '2025-12-17 21:02:19'),
	(3, 'Dedy Wahyudi, S.Kom', 'Sekretaris Desa', 'secretary', 'Bertanggung jawab atas administrasi desa', 'village-officials/01KD50TVJSNKRD4PE8FZZGWQBE.jpg', 2, 1, '2025-12-15 19:46:34', '2025-12-23 00:12:32'),
	(4, 'Sri Lestari', 'Kasi Pemerintahan', 'staff', 'Urusan pemerintahan dan kependudukan', 'village-officials/01KD50XJFQM2WBN82VQSHNA49Y.JPG', 3, 1, '2025-12-15 19:46:34', '2025-12-23 00:14:01'),
	(5, 'Novi Febbrina, S.Sos', 'Kasi Kesejahteraan', 'staff', 'Urusan pembangunan dan kesejahteraan', 'village-officials/01KDHQ39DD0M013CCDZZN180RP.JPG', 4, 1, '2025-12-15 19:46:34', '2025-12-27 22:32:31'),
	(6, 'Merita Reski Pratiwi, S.E.Sy', 'Kasi Pelayanan', 'staff', 'Pelaksana Tugas Operasional dibidang Pelayanan', 'village-officials/01KDHQ82MBEFFSZG6XTPZBPZ1G.JPG', 5, 1, '2025-12-15 19:46:34', '2025-12-27 22:41:23'),
	(7, 'Falista Tanzilah, S.AP', 'Kaur Keuangan', 'staff', 'Pengelolaan Keuangan Desa', 'village-officials/01KDHQAYFVYYXF9YT6X2HFPW3R.JPG', 6, 1, '2025-12-15 19:46:34', '2025-12-27 22:36:41'),
	(8, 'Murina', 'Kaur Umum dan TU', 'staff', 'Urusan Tata Naskah Desa dan Aset', 'village-officials/01KDHQP5KE25QZ7K4D27JR7FW9.JPG', 7, 1, '2025-12-15 19:46:34', '2025-12-27 22:42:49'),
	(9, 'Yulianti', 'Kaur Perencanaan', 'staff', 'Perencanaan Pembangunan Desa', 'village-officials/01KDHQR21DWAD9Z1P4F1A6NJD0.JPG', 8, 1, '2025-12-15 19:46:34', '2025-12-27 22:43:51'),
	(10, 'Jumadi, S.H', 'Kepala Dusun Sinar Raya', 'staff', 'Urusan Kewilayahan Dusun', 'village-officials/01KDHQTCZV77XQ8WKHQYATVJZY.jpg', 9, 1, '2025-12-27 22:45:08', '2025-12-27 22:45:08'),
	(11, 'Degi Aditya', 'Kepala Dusun Pusaka Jaya', 'staff', 'Urusan Kewilayahan Dusun', 'village-officials/01KDHQWGQSJV7DXEZ783P2JYNV.jpg', 10, 1, '2025-12-27 22:46:17', '2025-12-27 22:46:17'),
	(12, 'Musdar', 'Kepala Dusun Nek Gelong', 'staff', 'Urusan Kewilayahan Dusun', 'village-officials/01KDHQXY8D56P61EP5XPGTBAYV.jpg', 11, 1, '2025-12-27 22:47:04', '2025-12-27 22:47:04'),
	(13, 'Asroni', 'Kepala Dusun Selendang', 'staff', 'Urusan Kewilayahan Dusun', 'village-officials/01KDHQZAYR3281336WCASXWAFE.jpg', 12, 1, '2025-12-27 22:47:50', '2025-12-27 22:47:50'),
	(14, 'Velis Okta Belia, S.P', 'Staff Pembantu Umum Desa', 'staff', 'Pembantu Umum Desa', 'village-officials/01KDHR2AWXG9CC0MG6M23KK3GX.jpeg', 13, 1, '2025-12-27 22:49:28', '2025-12-27 22:49:28');

-- Dumping structure for table desr8564_sempan.village_profiles
DROP TABLE IF EXISTS `village_profiles`;
CREATE TABLE IF NOT EXISTS `village_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `village_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `regency` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area_size` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `num_hamlets` int NOT NULL,
  `num_rw` int NOT NULL,
  `num_rt` int NOT NULL,
  `altitude` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.village_profiles: ~1 rows (approximately)
DELETE FROM `village_profiles`;
INSERT INTO `village_profiles` (`id`, `village_name`, `district`, `regency`, `province`, `postal_code`, `area_size`, `num_hamlets`, `num_rw`, `num_rt`, `altitude`, `created_at`, `updated_at`) VALUES
	(1, 'Desa Sempan', 'Kecamatan Pemali', 'Kabupaten Bangka', 'Kepulauan Bangka Belitung', '33255', '4.721,90  Ha', 4, 0, 8, '15 mdpl', '2025-12-15 19:46:34', '2025-12-27 23:02:26');

-- Dumping structure for table desr8564_sempan.village_stats
DROP TABLE IF EXISTS `village_stats`;
CREATE TABLE IF NOT EXISTS `village_stats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` int DEFAULT NULL,
  `data` json DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `village_stats_category_year_unique` (`category`,`year`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.village_stats: ~17 rows (approximately)
DELETE FROM `village_stats`;
INSERT INTO `village_stats` (`id`, `category`, `year`, `data`, `file_path`, `created_at`, `updated_at`) VALUES
	(1, 'penduduk', 2025, '{"male_total": 2047, "female_total": 1847, "population_total": 3894}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(2, 'pekerjaan', 2025, '{"occ_pns": 82, "occ_petani": 101, "occ_lainnya": 273, "occ_wiraswasta": 12}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(3, 'pendidikan', 2025, '{"edu_d3": 78, "edu_s1": 183, "edu_sd": 509, "edu_sma": 1087, "edu_smp": 560, "edu_s2_s3": 5}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(4, 'agama', 2025, '{"religion_hindu": 0, "religion_islam": 3890, "religion_buddha": 0, "religion_katolik": 0, "religion_kristen": 4}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(5, 'usia', 2025, '{"age_0_14": 1123, "age_15_64": 2287, "age_65_plus": 490}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(6, 'penduduk', 2026, '{"male_total": 0, "female_total": 0, "population_total": 0}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(7, 'agama', 2026, '{"religion_hindu": 0, "religion_islam": 0, "religion_buddha": 0, "religion_katolik": 0, "religion_kristen": 0}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(8, 'pendidikan', 2023, '{"edu_d3": 76, "edu_s1": 133, "edu_sd": 823, "edu_sma": 968, "edu_smp": 381, "edu_s2_s3": 5}', 'village-stats-excel/01KZQTPCV9PVT54KHAHRA1674Q.xlsx', '2026-08-11 00:01:58', '2026-08-11 00:13:22'),
	(9, 'pekerjaan', 2023, '{"occ_pns": 82, "occ_petani": 101, "occ_lainnya": 272, "occ_wiraswasta": 137}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(10, 'agama', 2023, '{"religion_hindu": 0, "religion_islam": 3878, "religion_buddha": 0, "religion_katolik": 0, "religion_kristen": 0}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(11, 'usia', 2023, '{"age_0_14": 1204, "age_15_64": 2221, "age_65_plus": 453}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(12, 'penduduk', 2023, '{"male_total": 2045, "female_total": 1833, "population_total": 3878}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(13, 'pekerjaan', 2024, '{"occ_pns": 82, "occ_petani": 101, "occ_lainnya": 273, "occ_wiraswasta": 12}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(14, 'pendidikan', 2024, '{"edu_d3": 76, "edu_s1": 133, "edu_sd": 823, "edu_sma": 968, "edu_smp": 381, "edu_s2_s3": 5}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(15, 'agama', 2024, '{"religion_hindu": 0, "religion_islam": 3861, "religion_buddha": 0, "religion_katolik": 0, "religion_kristen": 0}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(16, 'usia', 2024, '{"age_0_14": 1096, "age_15_64": 2269, "age_65_plus": 496}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58'),
	(17, 'penduduk', 2024, '{"male_total": 2036, "female_total": 1825, "population_total": 3861}', NULL, '2026-08-11 00:01:58', '2026-08-11 00:01:58');

-- Dumping structure for table desr8564_sempan.village_visions
DROP TABLE IF EXISTS `village_visions`;
CREATE TABLE IF NOT EXISTS `village_visions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vision` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table desr8564_sempan.village_visions: ~1 rows (approximately)
DELETE FROM `village_visions`;
INSERT INTO `village_visions` (`id`, `vision`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Terwujudnya Desa Sempan yang Maju, Mandiri, Sejahtera, dan Berakhlak Mulia berlandaskan Gotong Royong.', 1, '2025-12-15 19:46:34', '2025-12-15 19:46:34');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;

@extends('layouts.template')

@section('styles')
    <style>

    </style>
@endsection

@section('title', 'Dashboard')

@section('bcActive', 'Dashboard')

@section('titleContent', 'Dashboard')

@section('content')
    <!-- QUICK TABS -->
    <nav class="qtabs">
        <button class="qtab active"><i class="fa-solid fa-house"></i> Home</button>
        <button class="qtab"><i class="fa-solid fa-chart-line"></i> Produksi Cabang</button>
        <button class="qtab"><i class="fa-solid fa-chart-column"></i> Loss Ratio UW Year</button>
        <button class="qtab"><i class="fa-solid fa-chart-area"></i> Loss Ratio Polis Year</button>
        <button class="qtab"><i class="fa-solid fa-file-invoice"></i> Tagihan Individu</button>
        <button class="qtab"><i class="fa-solid fa-ban"></i> Batal &gt;120H</button>
        <button class="qtab"><i class="fa-solid fa-file-invoice-dollar"></i> Tagihan Kumpulan</button>
        <button class="qtab"><i class="fa-solid fa-list-check"></i> Task</button>
        <button class="qtab"><i class="fa-solid fa-clipboard-list"></i> Rekap Klaim</button>
        <button class="qtab"><i class="fa-solid fa-landmark"></i> Rekap Rek. Koran</button>
    </nav>


    <div class="content">
        <div class="pg-hdr">
            <div>
                <h1><i class="fa-solid fa-gauge-high"></i> Dashboard Utama</h1>
                <p><i class="fa-regular fa-calendar"></i> Selasa, 09 Januari 2024 &nbsp;·&nbsp; <i
                        class="fa-solid fa-location-dot"></i> Jl. Sultan Agung No. 11-12, Jakarta Selatan</p>
            </div>
            <div class="hdr-act">
                <button class="btn btn-outline"><i class="fa-solid fa-download"></i> <span
                        class="lbl">Export</span></button>
                <button class="btn btn-primary"><i class="fa-solid fa-plus"></i> <span class="lbl">Tambah
                        Baru</span></button>
            </div>
        </div>

        <!-- KPI -->
        <div class="kpi-grid">
            <div class="kpi-card blue">
                <div class="kpi-top">
                    <div class="kpi-ic"><i class="fa-solid fa-file-shield"></i></div>
                    <span class="kpi-trend t-up"><i class="fa-solid fa-arrow-trend-up"></i> 12%</span>
                </div>
                <div class="kpi-val">4,823</div>
                <div class="kpi-name">Total Polis Aktif</div>
                <div class="kpi-sub"><i class="fa-solid fa-circle-plus" style="color:var(--green)"></i> +128
                    polis baru bulan ini</div>
            </div>
            <div class="kpi-card green">
                <div class="kpi-top">
                    <div class="kpi-ic"><i class="fa-solid fa-sack-dollar"></i></div>
                    <span class="kpi-trend t-up"><i class="fa-solid fa-arrow-trend-up"></i> 8.4%</span>
                </div>
                <div class="kpi-val">Rp 2,4M</div>
                <div class="kpi-name">Premi Terkumpul</div>
                <div class="kpi-sub"><i class="fa-solid fa-bullseye"></i> Target bulan: Rp 3,0M</div>
            </div>
            <div class="kpi-card gold">
                <div class="kpi-top">
                    <div class="kpi-ic"><i class="fa-solid fa-hourglass-half"></i></div>
                    <span class="kpi-trend t-down"><i class="fa-solid fa-arrow-trend-down"></i> 3.1%</span>
                </div>
                <div class="kpi-val">142</div>
                <div class="kpi-name">Klaim Pending</div>
                <div class="kpi-sub"><i class="fa-solid fa-triangle-exclamation" style="color:var(--gold)"></i>
                    18 klaim perlu tindakan</div>
            </div>
            <div class="kpi-card red">
                <div class="kpi-top">
                    <div class="kpi-ic"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <span class="kpi-trend t-down"><i class="fa-solid fa-arrow-trend-down"></i> 5.2%</span>
                </div>
                <div class="kpi-val">67</div>
                <div class="kpi-name">Batal Otomatis &gt;120H</div>
                <div class="kpi-sub"><i class="fa-solid fa-circle-exclamation" style="color:var(--red)"></i>
                    Perlu tindak lanjut segera</div>
            </div>
        </div>

        <!-- Bottom -->
        <div class="btm-grid">

            <!-- News -->
            <div class="card">
                <div class="card-hdr">
                    <div class="card-ttl"><i class="fa-solid fa-bullhorn"></i> Informasi &amp; Berita</div>
                    <a class="card-lnk" href="#"><i class="fa-solid fa-plus" style="font-size:10px"></i>
                        Tambah</a>
                </div>

                <div class="news-item">
                    <div class="ni-ic blue"><i class="fa-solid fa-user-check"></i></div>
                    <div class="ni-body">
                        <div class="ni-title">Cara Approve User BPR – Legal &amp; Tehnik</div>
                        <div class="ni-meta"><span class="ni-from"><i class="fa-solid fa-arrow-right"
                                    style="font-size:8px"></i> All User Al Amin Pusat</span><span
                                class="pill pill-blue">Tutorial</span><span class="ni-reads"><i
                                    class="fa-regular fa-eye"></i> 14x</span></div>
                    </div>
                    <div class="ni-time">09 Jan 2024<br>14:12</div>
                </div>

                <div class="news-item">
                    <div class="ni-ic gold"><i class="fa-solid fa-clock"></i></div>
                    <div class="ni-body">
                        <div class="ni-title">Melihat Data yang Belum Disetujui</div>
                        <div class="ni-meta"><span class="ni-from"><i class="fa-solid fa-arrow-right"
                                    style="font-size:8px"></i> User Rekanan/Pemeggang Polis</span><span
                                class="pill pill-blue">Tutorial</span><span class="ni-reads"><i
                                    class="fa-regular fa-eye"></i> 27x</span></div>
                    </div>
                    <div class="ni-time">13 Nov 2023<br>16:53</div>
                </div>

                <div class="news-item">
                    <div class="ni-ic green"><i class="fa-solid fa-upload"></i></div>
                    <div class="ni-body">
                        <div class="ni-title">Cara Unggah Bukti Pembayaran Kontribusi</div>
                        <div class="ni-meta"><span class="ni-from"><i class="fa-solid fa-arrow-right"
                                    style="font-size:8px"></i> User Rekanan/Pemeggang Polis</span><span
                                class="pill pill-blue">Tutorial</span><span class="ni-reads"><i
                                    class="fa-regular fa-eye"></i> 42x</span></div>
                    </div>
                    <div class="ni-time">13 Nov 2023<br>16:52</div>
                </div>

                <div class="news-item">
                    <div class="ni-ic purple"><i class="fa-solid fa-pen-to-square"></i></div>
                    <div class="ni-body">
                        <div class="ni-title">Cara Revisi Data Peserta Sebelum Dibuatkan Tagihan Kumpulan</div>
                        <div class="ni-meta"><span class="ni-from"><i class="fa-solid fa-arrow-right"
                                    style="font-size:8px"></i> User Rekanan/Pemeggang Polis</span><span
                                class="pill pill-blue">Tutorial</span><span class="ni-reads"><i
                                    class="fa-regular fa-eye"></i> 40x</span></div>
                    </div>
                    <div class="ni-time">13 Nov 2023<br>16:51</div>
                </div>

                <div class="news-item">
                    <div class="ni-ic blue"><i class="fa-solid fa-rotate-left"></i></div>
                    <div class="ni-body">
                        <div class="ni-title">Cara Pengajuan Pembatalan Peserta untuk Refund Sesuai PKS</div>
                        <div class="ni-meta"><span class="ni-from"><i class="fa-solid fa-arrow-right"
                                    style="font-size:8px"></i> User Rekanan/Pemeggang Polis</span><span
                                class="pill pill-blue">Tutorial</span><span class="ni-reads"><i
                                    class="fa-regular fa-eye"></i> 51x</span></div>
                    </div>
                    <div class="ni-time">13 Nov 2023<br>16:51</div>
                </div>

                <div class="news-item">
                    <div class="ni-ic red"><i class="fa-solid fa-circle-xmark"></i></div>
                    <div class="ni-body">
                        <div class="ni-title">Cara Pembatalan Data Peserta Sebelum Dibuatkan Tagihan Kumpulan</div>
                        <div class="ni-meta"><span class="ni-from"><i class="fa-solid fa-arrow-right"
                                    style="font-size:8px"></i> User Rekanan/Pemeggang Polis</span><span
                                class="pill pill-blue">Tutorial</span><span class="ni-reads"><i
                                    class="fa-regular fa-eye"></i> 20x</span></div>
                    </div>
                    <div class="ni-time">13 Nov 2023<br>16:50</div>
                </div>

                <div class="news-item">
                    <div class="ni-ic green"><i class="fa-solid fa-file-invoice"></i></div>
                    <div class="ni-body">
                        <div class="ni-title">Cara Membuat Tagihan Kumpulan</div>
                        <div class="ni-meta"><span class="ni-from"><i class="fa-solid fa-arrow-right"
                                    style="font-size:8px"></i> User Rekanan/Pemeggang Polis</span><span
                                class="pill pill-blue">Tutorial</span><span class="ni-reads"><i
                                    class="fa-regular fa-eye"></i> 23x</span></div>
                    </div>
                    <div class="ni-time">13 Nov 2023<br>16:49</div>
                </div>
            </div>

            <!-- Right column -->
            <div class="right-col">

                <div class="card">
                    <div class="card-hdr">
                        <div class="card-ttl"><i class="fa-solid fa-bolt"></i> Aktivitas Terakhir</div><a
                            class="card-lnk" href="#">Lihat Semua</a>
                    </div>
                    <div class="act-item">
                        <div class="act-ic green"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <div class="act-tx"><strong>budi.santoso</strong> approve tagihan #TK-2024-001</div>
                            <div class="act-time"><i class="fa-regular fa-clock"></i> 2 menit lalu</div>
                        </div>
                    </div>
                    <div class="act-item">
                        <div class="act-ic blue"><i class="fa-solid fa-file-circle-plus"></i></div>
                        <div>
                            <div class="act-tx">Polis baru <strong>#POL-8821</strong> berhasil didaftarkan</div>
                            <div class="act-time"><i class="fa-regular fa-clock"></i> 15 menit lalu</div>
                        </div>
                    </div>
                    <div class="act-item">
                        <div class="act-ic gold"><i class="fa-solid fa-hourglass-half"></i></div>
                        <div>
                            <div class="act-tx">Klaim <strong>#KLM-4432</strong> menunggu verifikasi</div>
                            <div class="act-time"><i class="fa-regular fa-clock"></i> 1 jam lalu</div>
                        </div>
                    </div>
                    <div class="act-item">
                        <div class="act-ic red"><i class="fa-solid fa-ban"></i></div>
                        <div>
                            <div class="act-tx">3 polis batal otomatis &gt;120 hari</div>
                            <div class="act-time"><i class="fa-regular fa-clock"></i> 2 jam lalu</div>
                        </div>
                    </div>
                    <div class="act-item">
                        <div class="act-ic green"><i class="fa-solid fa-circle-dollar-to-slot"></i></div>
                        <div>
                            <div class="act-tx">Kontribusi <strong>Rp 4.500.000</strong> terverifikasi</div>
                            <div class="act-time"><i class="fa-regular fa-clock"></i> 3 jam lalu</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-hdr">
                        <div class="card-ttl"><i class="fa-solid fa-chart-pie"></i> Ringkasan Kinerja</div>
                    </div>
                    <div class="prog-list">
                        <div>
                            <div class="prog-top"><span class="prog-lbl" style="color:var(--accent)"><i
                                        class="fa-solid fa-circle"></i> Loss Ratio UW Year</span><span
                                    class="prog-val">72%</span></div>
                            <div class="prog-bar">
                                <div class="prog-fill f-blue" data-w="72"></div>
                            </div>
                        </div>
                        <div>
                            <div class="prog-top"><span class="prog-lbl" style="color:var(--green)"><i
                                        class="fa-solid fa-circle"></i> Loss Ratio Polis Year</span><span
                                    class="prog-val">58%</span></div>
                            <div class="prog-bar">
                                <div class="prog-fill f-green" data-w="58"></div>
                            </div>
                        </div>
                        <div>
                            <div class="prog-top"><span class="prog-lbl" style="color:var(--gold)"><i
                                        class="fa-solid fa-circle"></i> Tagihan Terkirim</span><span
                                    class="prog-val">89%</span></div>
                            <div class="prog-bar">
                                <div class="prog-fill f-gold" data-w="89"></div>
                            </div>
                        </div>
                        <div>
                            <div class="prog-top"><span class="prog-lbl" style="color:var(--red)"><i
                                        class="fa-solid fa-circle"></i> Klaim Diselesaikan</span><span
                                    class="prog-val">44%</span></div>
                            <div class="prog-bar">
                                <div class="prog-fill f-red" data-w="44"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-hdr">
                        <div class="card-ttl"><i class="fa-solid fa-server"></i> Status Sistem</div>
                    </div>
                    <div class="sys-row">
                        <div class="sys-dot" style="background:var(--green)"></div>
                        <div class="sys-info">
                            <div class="sys-name">Web Server</div>
                            <div class="sys-desc">Nginx · Port 443</div>
                        </div><span class="sys-stat" style="color:var(--green)">Online</span>
                    </div>
                    <div class="sys-row">
                        <div class="sys-dot" style="background:var(--green)"></div>
                        <div class="sys-info">
                            <div class="sys-name">Database</div>
                            <div class="sys-desc">MySQL · Uptime 99.9%</div>
                        </div><span class="sys-stat" style="color:var(--green)">Online</span>
                    </div>
                    <div class="sys-row">
                        <div class="sys-dot" style="background:var(--gold)"></div>
                        <div class="sys-info">
                            <div class="sys-name">Email Server</div>
                            <div class="sys-desc">SMTP · Queue 12</div>
                        </div><span class="sys-stat" style="color:var(--gold)">Antrian</span>
                    </div>
                    <div class="sys-row">
                        <div class="sys-dot" style="background:var(--green)"></div>
                        <div class="sys-info">
                            <div class="sys-name">Backup</div>
                            <div class="sys-desc">Terakhir: 08 Jan 23:00</div>
                        </div><span class="sys-stat" style="color:var(--green)">Selesai</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

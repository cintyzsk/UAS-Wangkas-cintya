<div>
    <section class="py-6 text-center" style="background-color: #f8fafc;"> 
        <div class="container">
            <img src="{{ asset('compiled/jpg/logopenus.png') }}"
                 alt="Logo Sekolah"
                 class="mb-4 rounded-circle border border-5 border-white shadow-lg"
                 style="
                     height: 160px;
                     width: 160px;
                     object-fit: contain;
                     filter: drop-shadow(0 4px 12px rgba(168, 85, 247, 0.2));
                     transition: 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                 "
                 onmouseover="this.style.transform='translateY(-5px) scale(1.03)'"
                 onmouseout="this.style.transform='translateY(0) scale(1)'"
            >

            <h1 class="display-5 fw-bolder text-dark mt-4">SMK Plus Pelita Nusantara</h1>
            <p class="text-secondary mb-5 fs-4 fw-light" style="max-width: 700px; margin: 0 auto;">
                <span class="badge rounded-pill px-3 py-2 me-2" style="background-color: #a855f7;">SMK BISA!</span> 
                Mencetak talenta Siap Kerja, Hebat, dan Kompeten di era digital.
            </p>
            <a href="#kontak" class="btn btn-lg shadow-sm text-white fw-bold" 
               style="background: linear-gradient(90deg, #f43f5e 0%, #a855f7 100%); border: none; padding: 12px 30px;">
               Hubungi Kami Sekarang
            </a>
        </div>
    </section>

    <section id="tentang" class="py-6 bg-white">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-md-6 order-md-2"> 
                    <div class="p-3 bg-light rounded-3 shadow-lg">
                        <img src="{{ asset('compiled/jpg/aestheticsekolah.jpg') }}" class="img-fluid rounded-3" alt="Gedung Sekolah" style="aspect-ratio: 16/10; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-6 order-md-1">
                    <p class="text-uppercase fw-bold mb-1" style="color: #f43f5e;">Profil</p>
                    <h2 class="fw-bolder mb-4">Mengenal Lebih Dekat Sekolah Kami</h2>
                    <p class="text-muted fs-5">SMK Plus Pelita Nusantara berkomitmen mencetak siswa yang unggul, berkarakter, dan siap menghadapi dunia industri modern dengan kurikulum berbasis praktik.</p>
                    <ul class="list-unstyled mt-4">
                        <li class="d-flex align-items-start mb-3">
                            <span class="badge p-2 me-3 rounded-circle" style="background-color: #a855f7;"><i class="bi bi-gear-fill"></i></span> 
                            <div>
                                <h6 class="fw-bold mb-0">Program Keahlian Terkini</h6>
                                <small class="text-muted">Relevan dengan kebutuhan pasar kerja global.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start mb-3">
                            <span class="badge p-2 me-3 rounded-circle" style="background-color: #a855f7;"><i class="bi bi-lightbulb-fill"></i></span> 
                            <div>
                                <h6 class="fw-bold mb-0">Fasilitas Berstandar Industri</h6>
                                <small class="text-muted">Laboratorium, bengkel, dan lingkungan belajar kondusif.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start">
                            <span class="badge p-2 me-3 rounded-circle" style="background-color: #a855f7;"><i class="bi bi-person-check-fill"></i></span> 
                            <div>
                                <h6 class="fw-bold mb-0">Pengembangan Karakter Unggul</h6>
                                <small class="text-muted">Fokus pada disiplin, etika, dan kepemimpinan.</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="sejarah" class="py-6" style="background-color: #f1f5f9;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bolder text-dark">Latar Belakang Institusi</h2>
            </div>
            <p class="text-dark fs-5 text-center px-lg-5" style="max-width: 900px; margin: auto; line-height: 1.8;">
                Didirikan sejak Tahun Pendirian di Jakarta, SMK Plus Pelita Nusantara telah bertransformasi menjadi pusat pendidikan kejuruan yang inovatif. Kami berkomitmen menyediakan lingkungan belajar terbaik dengan tenaga pendidik profesional dan program keahlian yang selalu diperbarui, memastikan lulusan kami siap bersaing di dunia kerja yang kompetitif.
            </p>
        </div>
    </section>

    <section id="visi" class="py-6 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bolder text-dark">Tujuan & Prinsip Kami</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-lg h-100 p-3" style="border-left: 5px solid #a855f7; background-color: #faf8ff;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-eye-fill fs-2 me-3" style="color: #a855f7;"></i>
                                <h4 class="fw-bold text-dark mb-0">Visi Sekolah</h4>
                            </div>
                            <p class="fs-5 text-dark">Menjadi sekolah unggul dalam bidang teknologi dan karakter, menghasilkan lulusan yang adaptif dan berdaya saing global.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-lg h-100 p-3" style="border-left: 5px solid #f43f5e; background-color: #fff8f9;">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-bullseye fs-2 me-3" style="color: #f43f5e;"></i>
                                <h4 class="fw-bold text-dark mb-0">Misi Sekolah</h4>
                            </div>
                            <ul class="list-unstyled text-dark fs-6" style="line-height: 2;">
                                <li><i class="bi bi-check-circle-fill me-2" style="color: #10b981;"></i> Meningkatkan kualitas pembelajaran berbasis teknologi terkini.</li>
                                <li><i class="bi bi-check-circle-fill me-2" style="color: #10b981;"></i> Membentuk siswa disiplin, kreatif, dan berakhlak mulia.</li>
                                <li><i class="bi bi-check-circle-fill me-2" style="color: #10b981;"></i> Membangun kemitraan strategis dengan dunia industri/DUDI.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-6 text-white" style="background-color: #1e1b4b;"> 
        <div class="container text-center">
            <h2 class="fw-bolder mb-3">Siap Bergabung Bersama Kami?</h2>
            <p class="fs-5 mb-5 opacity-75">Dapatkan informasi lengkap tentang pendaftaran dan program unggulan kami.</p>

            <div class="row justify-content-center g-4">
                <div class="col-lg-10">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <i class="bi bi-geo-alt-fill fs-3 mb-2" style="color: #f43f5e;"></i>
                            <h6 class="fw-bold">Alamat</h6>
                            <p class="mb-0 opacity-75">Jl. Golf RT06/RW08, Kelurahan Ciriung, Kecamatan Cibinong, Kabupaten Bogor, Jawa Barat</p>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-phone-fill fs-3 mb-2" style="color: #a855f7;"></i>
                            <h6 class="fw-bold">Telepon</h6>
                            <p class="mb-0 opacity-75">(021) 9843562</p>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-globe2 fs-3 mb-2" style="color: #a855f7;"></i>
                            <h6 class="fw-bold">Website</h6>
                            <p class="mb-0"><a href="http://smkpenus.sch.id" class="text-white text-decoration-none opacity-75">smkpenus.sch.id</a></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <a href="#" class="btn btn-lg mt-5 fw-bold shadow-lg text-white" 
               style="background: linear-gradient(90deg, #f43f5e 0%, #a855f7 100%); border: none; padding: 15px 40px; border-radius: 10px;">
               Daftar Online Sekarang
            </a>
        </div>
    </section>
</div>
<section class="hero" id="home">
    <div class="hero-content">
        <p class="eyebrow">Voice Over Talent & Business Storyteller</p>
        <h1>Suara yang Menjual, Karakter yang <span>Bercerita.</span></h1>
        <p class="hero-text">AuraVoices membantu brand, kreator, dan bisnis menghadirkan narasi yang jernih, hangat, dan mudah diingat.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="#kontak">Kolaborasi Sekarang</a>
            <a class="btn btn-ghost" href="#portfolio">Lihat Portfolio</a>
        </div>
    </div>

    <div class="hero-visual">
        <div class="profile-card">
            <img src="<?= BASE_URL; ?>/assets/images/profile-voice.svg" alt="Ilustrasi profil voice over talent">
        </div>
    </div>
</section>

<section class="section portfolio" id="portfolio">
    <div class="section-heading">
        <p class="eyebrow">Selected Works</p>
        <h2>Portfolio Voice Over</h2>
        <p>Beberapa gaya produksi suara untuk kebutuhan komersial, kreatif, dan narasi profesional.</p>
    </div>

    <div class="portfolio-grid">
        <?php foreach ($portfolio as $item): ?>
            <article class="portfolio-card">
                <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?>">
                <div>
                    <h3><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <a class="btn btn-primary" href="https://drive.google.com/drive/folders/1fPBGRs6NJdruxhH0puDSzS5GaQurQrrY?usp=sharing" target="_blank" rel="noopener">Akses Google Drive Portfolio</a>
</section>

<section class="section testimonials" id="testimoni">
    <div class="section-heading">
        <p class="eyebrow">Client Notes</p>
        <h2>Rating & Testimoni</h2>
        <p>Dipercaya untuk proyek iklan, konten digital, dubbing, dan video profil bisnis.</p>
    </div>

    <div class="testimonial-grid">
        <?php foreach ($testimonials as $testimonial): ?>
            <article class="testimonial-card">
                <div class="stars"><?= htmlspecialchars($testimonial['rating'], ENT_QUOTES, 'UTF-8'); ?></div>
                <p>"<?= htmlspecialchars($testimonial['content'], ENT_QUOTES, 'UTF-8'); ?>"</p>
                <strong><?= htmlspecialchars($testimonial['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section contact" id="kontak">
    <div class="contact-panel">
        <div>
            <p class="eyebrow">Contact</p>
            <h2>Siap Membuat Suara Brand Lebih Berkesan?</h2>
            <p>Kirim brief singkat melalui WhatsApp atau email. Tidak ada database, tidak ada login, hanya landing page portfolio yang ringan.</p>
        </div>
        <div class="contact-actions">
            <a class="btn btn-primary" href="https://wa.me/6281234567890" target="_blank" rel="noopener">Hubungi WhatsApp</a>
            <a class="btn btn-ghost" href="mailto:hello@auravoices.com">hello@auravoices.com</a>
        </div>
    </div>
</section>


<section class="hero">
    <div class="hero__banner">
        <div class="hero__content">
            <h1 class="hero__title">Аксессуары для iPhone 13 Pro Max</h1>
            <p class="hero__subtitle">Подборка чехлов и наушников под ваш смартфон</p>
        </div>
        <div class="hero__image hero__image--placeholder">
            <span class="placeholder-label">баннер с iPhone</span>
        </div>
    </div>
</section>

<section class="product-section">
    <h2 class="product-section__title">Чехлы</h2>
    <div class="product-grid">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <article class="product-card">
                <div class="product-card__image product-card__image--placeholder">
                    <span class="placeholder-label">изображение чехла</span>
                </div>
                <h3 class="product-card__name">Название чехла</h3>
                <div class="product-card__bottom">
                    <div class="product-card__price">
                        <span class="product-card__price-current">2 927 ₸</span>
                    </div>
                    <div class="product-card__rating">4.7</div>
                </div>
            </article>
        <?php endfor; ?>
    </div>
</section>

<section class="product-section">
    <h2 class="product-section__title">Наушники</h2>
    <div class="product-grid">
        <?php for ($i = 0; $i < 8; $i++): ?>
            <article class="product-card">
                <div class="product-card__image product-card__image--placeholder">
                    <span class="placeholder-label">изображение наушников</span>
                </div>
                <h3 class="product-card__name">Название наушников</h3>
                <div class="product-card__bottom">
                    <div class="product-card__price">
                        <span class="product-card__price-current">2 927 ₸</span>
                        <?php if ($i === 1): ?>
                            <span class="product-card__price-old">3 527 ₸</span>
                            <span class="product-card__discount">-20%</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-card__rating">4.7</div>
                </div>
            </article>
        <?php endfor; ?>
    </div>
</section>

<section class="product-section">
    <h2 class="product-section__title">Беспроводные наушники</h2>
    <div class="product-grid">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <article class="product-card">
                <div class="product-card__image product-card__image--placeholder">
                    <span class="placeholder-label">беспроводные наушники</span>
                </div>
                <h3 class="product-card__name">Беспроводные наушники</h3>
                <div class="product-card__bottom">
                    <div class="product-card__price">
                        <span class="product-card__price-current">6 527 ₸</span>
                    </div>
                    <div class="product-card__rating">4.7</div>
                </div>
            </article>
        <?php endfor; ?>
    </div>
</section>


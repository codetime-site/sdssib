<section class="feature_section">
    <div class="feature_section__container">
        <article class="feature_card">
            <div class="feature_card__image_wrap">
                <img src="https://akademlaser.ru/images/bg/reason-bg.jpg" alt="Описание изображения"
                    class="feature_card__image" />
            </div>
            <div class="feature_card__content">
                <h2 class="feature_card__title">
                    Заголовок вашей секции или услуги
                </h2>
            </div>
        </article>
    </div>
</section>

<style>
    .feature_section {
        padding: 40px 20px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    .feature_section__container {
        max-width: 420px;
        /* Ширина карточки, при необходимости можно изменить */
        margin: 0 auto;
    }

    .feature_card {
        background-color: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        /* Обрезает углы изображения по радиусу карточки */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .feature_card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .feature_card__image_wrap {
        width: 100%;
        height: 240px;
        overflow: hidden;
    }

    .feature_card__image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* Картинка заполняет блок без искажений */
        display: block;
        transition: transform 0.4s ease;
    }

    .feature_card:hover .feature_card__image {
        transform: scale(1.04);
        /* Легкое приближение при наведении */
    }

    .feature_card__content {
        padding: 24px;
    }

    .feature_card__title {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        line-height: 1.4;
        color: #1f2937;
    }
</style>
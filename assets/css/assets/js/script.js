// إظهار رسالة ترحيبية عند الضغط على زر التعرف على قواعد البيانات
document.addEventListener("DOMContentLoaded", function () {

    // الانتقال السلس بين أقسام الصفحة
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(function (link) {
        link.addEventListener("click", function (event) {
            const targetId = this.getAttribute("href");

            if (targetId && targetId.length > 1) {
                const target = document.querySelector(targetId);

                if (target) {
                    event.preventDefault();
                    target.scrollIntoView({
                        behavior: "smooth"
                    });
                }
            }
        });
    });

    // رسالة عند الضغط على بطاقات قواعد البيانات
    const cards = document.querySelectorAll(".database-card");

    cards.forEach(function (card) {
        card.addEventListener("click", function () {
            this.style.borderColor = "#c16b89";
        });
    });

});

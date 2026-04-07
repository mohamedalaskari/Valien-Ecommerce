document.addEventListener("DOMContentLoaded", () => {
    if (document.querySelector(".shopping-cart-container")) {
        return;
    }

    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const toastContainer = document.getElementById("toast-container");

    function showToast(message) {
        const toast = document.createElement("div");
        toast.className = "toast-message";
        toast.innerHTML = `<i class="bi bi-check-circle-fill"></i> ${message}`;
        toastContainer.appendChild(toast);

        setTimeout(() => toast.remove(), 3300);
    }

    /* ----------------------------------------------------
       🎨 Color Selection Functionality
    ---------------------------------------------------- */
    document.querySelectorAll(".product-colors").forEach((colorContainer) => {
        const productCard = colorContainer.closest(".product-card");
        const productImage = productCard.querySelector(".product-main-image");
        const addToCartBtn = productCard.querySelector(".add-to-cart-btn");

        colorContainer
            .querySelectorAll(".color-circle")
            .forEach((colorCircle) => {
                colorCircle.addEventListener("click", (e) => {
                    e.stopPropagation(); // منع الانتقال لصفحة التفاصيل

                    // إزالة active من كل الألوان
                    colorContainer
                        .querySelectorAll(".color-circle")
                        .forEach((c) => c.classList.remove("active"));

                    // إضافة active للون المختار
                    colorCircle.classList.add("active");

                    // تغيير الصورة مع transition
                    const newImage = colorCircle.dataset.image;
                    const selectedColor = colorCircle.dataset.color;

                    if (newImage && productImage) {
                        productImage.style.opacity = "0";
                        setTimeout(() => {
                            productImage.src = newImage;
                            productImage.style.opacity = "1";
                        }, 150);
                    }

                    // تحديث اللون المختار في زر السلة
                    if (addToCartBtn) {
                        addToCartBtn.dataset.selectedColor = selectedColor;
                    }
                });
            });
    });

    /* ----------------------------------------------------
       🛒 Add To Cart Functionality (معدل)
    ---------------------------------------------------- */
    const cartSelectors =
        ".add-to-cart-btn, .deal-add-btn, .best-add-btn, .btn.btn-secondary";
    const cartButtons = document.querySelectorAll(cartSelectors);

    cartButtons.forEach((btn) => {
        btn.addEventListener("click", async (e) => {
            e.preventDefault();

            const url = btn.dataset.url;
            const productId = btn.dataset.productId;
            const selectedColor = btn.dataset.selectedColor; // ✅ اللون المختار

            if (!url || !productId) {
                console.warn(
                    "⚠️ data-url أو data-product-id ناقص في زر السلة:",
                    btn
                );
                return;
            }

            try {
                const res = await fetch(url, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf,
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        color: selectedColor, // ✅ إرسال اللون
                    }),
                });

                let data = {};
                try {
                    data = await res.json();
                } catch (e) {}

                // ✅ تحويل تلقائي إلى تسجيل الدخول
                if (res.status === 401 || data.redirect) {
                    window.location.href = data.redirect ?? "/login";
                    return;
                }

                if (res.ok) {
                    showToast(data.message || "تم إضافة المنتج للسلة");
                } else {
                    showToast(data.message || "حدث خطأ أثناء إضافة المنتج");
                }
            } catch (err) {
                showToast("تعذر الاتصال بالخادم");
            }
        });
    });

    /* ----------------------------------------------------
       ❤️ Wishlist Toggle Functionality (نفس الكود السابق)
    ---------------------------------------------------- */
    const wishlistButtons = document.querySelectorAll(".wishlist-btn");

    wishlistButtons.forEach((btn) => {
        btn.addEventListener("click", async (e) => {
            e.preventDefault();
            e.stopPropagation(); // منع الانتقال لصفحة التفاصيل

            const url = btn.dataset.url;
            const productId = btn.dataset.productId;

            if (!url || !productId) {
                console.warn(
                    "⚠️ data-url أو data-product-id ناقص في زر المفضلة:",
                    btn
                );
                return;
            }

            try {
                const res = await fetch(url, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrf,
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                    body: JSON.stringify({ product_id: productId }),
                });

                let data = {};
                try {
                    data = await res.json();
                } catch (e) {}

                // ✅ تحويل تلقائي إلى تسجيل الدخول
                if (res.status === 401 || data.redirect) {
                    window.location.href = data.redirect ?? "/login";
                    return;
                }

                if (res.ok) {
                    showToast(data.message || "");

                    // 🔄 تحديث شكل الزر
                    const icon = btn.querySelector("i");

                    if (data.status === "added") {
                        btn.classList.add("active");
                        icon.className = "bi bi-heart-fill";
                    } else {
                        btn.classList.remove("active");
                        icon.className = "bi bi-heart";
                    }
                } else {
                    showToast(data.message || "حدث خطأ أثناء تحديث المفضلة");
                }
            } catch (err) {
                showToast("تعذر الاتصال بالخادم");
            }
        });
    });
});

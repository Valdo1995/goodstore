document.addEventListener("DOMContentLoaded", () => {
    cartNotification();
    smoothScroll();
    showToast();
    checkoutValidation();
    deleteCart();
});

function cartNotification() {
    const btns = document.querySelectorAll(".btn-primary");

    btns.forEach(btn => {
        btn.addEventListener("click", () => {
            showToast("Produk Masuk Keranjang");
        });
    });
}

function showToast(message) {
    let toast = document.createElement("div");
    toast.className = 'toast';
    toast.innerText = message;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.classList.add("show");
    }, 100);

    setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(() => toast.remove(), 300);
    }, 2500);
}

function smoothScroll()
{
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute("href"))
            ?.scrollIntoView({behavior: "smooth"});
        });
    });
}

function checkoutValidation() {
    const form = document.querySelector(".checkout form");

    if(!form) return;

    form.addEventListener("submit", e => {
        e.preventDefault();

        const inputs = document.querySelectorAll("input");

        inputs.forEach(input => {
            if (input.value.trim() === "") {
                input.style.color = "red";
                valid = false;
            } else {
                input.style.borderColor = "#add";
            }
            attaching;
        });

        if(!valid) {
            showToast("Lengkapi Form Semua");
            return;
        }

        showToast("Checkout Sukses!");

        setTimeout(() => {
            window.location.href = "/";
        }, 2000);
    });
}

function deleteCart() {
    const buttons = document.querySelectorAll(".remove");

    buttons.forEach(button => {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            if(confirm("Yakin menghapus cart ini??")) {
                this.closest("form").submit();
            }
        });
    });
}



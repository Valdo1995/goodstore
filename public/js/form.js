document.addEventListener("DOMContentLoaded", () => {
    alert("Selamat Datang Di Booking Padel GoodStore 🎾");
    formValidation();

});

function formValidation() {
    const buttons = document.querySelectorAll(".btn");

    buttons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            if(confirm("Data Booking Sudah Sesuai?")) {
                this.closest("form").submit();
            }
        });
    });
}



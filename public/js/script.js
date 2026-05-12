document.addEventListener("DOMContentLoaded", function () {

    if (document.getElementById("barChart")) {

        new Chart("barChart", {
            type: "bar",
            data: {
                labels: ["Пицца", "Бургеры", "Суши", "Салаты"],
                datasets: [{
                    label: "Популярность",
                    data: [120, 95, 85, 60]
                }]
            }
        });

    }

});
const tasks = document.querySelectorAll("li");

tasks.forEach((task, index) => {

    task.style.opacity = "0";
    task.style.transform = "translateY(20px)";

    setTimeout(() => {

        task.style.transition = "0.5s";

        task.style.opacity = "1";
        task.style.transform = "translateY(0)";

    }, index * 120);

});

const deleteButtons = document.querySelectorAll("a");

deleteButtons.forEach(button => {

    button.addEventListener("click", function(event) {

        const result = confirm("Удалить задачу?");

        if (!result) {

            event.preventDefault();

        }

    });

});

const form = document.querySelector("form");

form.addEventListener("submit", () => {

    const button = document.querySelector("button");

    button.innerText = "Добавление...";

});
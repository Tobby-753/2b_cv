function addField(containerId, inputName, max = 4) {
    const container = document.getElementById(containerId);

    if (!container) {
        console.error("Container not found:", containerId);
        return;
    }

    const currentFields = container.querySelectorAll("input, textarea").length;

    if (currentFields >= max) {
        alert("Maximum of " + max + " entries only.");
        return;
    }

    const div = document.createElement("div");
    div.className = "input-row";

    let input;

    if (inputName === "exp[]") {
        input = document.createElement("textarea");
    } else {
        input = document.createElement("input");
        input.type = "text";
    }

    input.name = inputName;
    input.placeholder = "Enter here";

    const removeBtn = document.createElement("button");
    removeBtn.type = "button";
    removeBtn.innerHTML = "✖";

    removeBtn.onclick = function () {
        div.remove();
    };

    div.appendChild(input);
    div.appendChild(removeBtn);

    container.appendChild(div);
}
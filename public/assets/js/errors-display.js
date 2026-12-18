let errorsDescriptions = document.querySelectorAll(".validation.error");

for (let i=0; i<errorsDescriptions.length; i++) {

  let nameOfId = errorsDescriptions[i].getAttribute("class").slice(17);

  document.querySelector("input#"+nameOfId).setAttribute("aria-invalid","true");

}


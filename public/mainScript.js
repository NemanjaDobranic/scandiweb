function checkAllProducts() {
  let nodeList = document.getElementsByName("product[]");
  nodeList.forEach((node) => (node.checked = true));
}

async function switchType() {
  const attributeId = document.getElementsByTagName("select")[0].value;
  if (!attributeId) {
    return;
  }

  const data = await fetch("/attribute/template/" + attributeId, {
    headers: {
      credentials: "same-origin",
      "content-type": "text/html",
      "X-Requested-With": "XMLHttpRequest",
    },
    method: "GET",
  });

  const html = await data.text();

  const form = document.getElementById("newProductForm");
  let attrDiv = document.getElementById("attribute");
  if (!attrDiv) {
    attrDiv = document.createElement("div");
  }

  attrDiv.setAttribute("id", "attribute");
  attrDiv.innerHTML = html;

  form.appendChild(attrDiv);
}

function populateAttributes(attributes, validationErrors) {
  const attrDiv = document.getElementById("attribute");
  if (!attrDiv) return;
  const inputs = attrDiv.getElementsByTagName("input");

  let i = 0;
  for (let input of inputs) {
    input.value = attributes[i];
    validationErrors[i] &&
      input.insertAdjacentHTML(
        "afterend",
        `<span>${validationErrors[i]}</span>`
      );
    i++;
  }
}

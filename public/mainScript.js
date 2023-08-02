function checkAllProducts() {
  let nodeList = document.getElementsByName("product[]");
  nodeList.forEach((node) => (node.checked = true));
}

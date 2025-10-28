const defaultFontSizes = new WeakMap();

function initializeDefaultFontSizes() {
  const elements = document.querySelectorAll("#wrapper, #wrapper *");
  elements.forEach((el) => {
    const style = window.getComputedStyle(el);
    defaultFontSizes.set(el, parseFloat(style.fontSize));
  });
}

function changeFontSize(action) {
  const elements = document.querySelectorAll("#wrapper, #wrapper *");

  elements.forEach((el) => {
    let currentFontSize =
      defaultFontSizes.get(el) ||
      parseFloat(window.getComputedStyle(el).fontSize);
    let newFontSize;

    if (action === "increase") {
      newFontSize = currentFontSize * 1.2;
    } else if (action === "decrease") {
      newFontSize = currentFontSize * 0.8;
    } else if (action === "default") {
      newFontSize = defaultFontSizes.get(el);
    }

    if (newFontSize) {
      newFontSize = Math.min(36, Math.max(10, newFontSize));
      el.style.fontSize = newFontSize + "px";
    }
  });
}

initializeDefaultFontSizes();

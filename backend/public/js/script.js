// Floating window SPA logic
document.addEventListener("DOMContentLoaded", () => {
  const floatingWindow = document.getElementById("floatingWindow");

  // Start with landing content
  loadLanding();

  function loadLanding() {
    floatingWindow.innerHTML = `
      <h2>Scents Freshify</h2>
      <p>(Click an option below)</p>
      <button class="btn" onclick="loadOptions()">Explore Perfumes</button>
    `;
  }

  window.loadOptions = function() {
    floatingWindow.innerHTML = `
      <h2>Select a Perfume</h2>
      <div class="options">
        <img src="images/perfume1.jpg" alt="Perfume 1" onclick="loadDetails('Perfume 1','$45','images/perfume1.jpg')">
        <img src="images/perfume2.jpg" alt="Perfume 2" onclick="loadDetails('Perfume 2','$50','images/perfume2.jpg')">
        <img src="images/perfume3.jpg" alt="Perfume 3" onclick="loadDetails('Perfume 3','$60','images/perfume3.jpg')">
        <img src="images/perfume4.jpg" alt="Perfume 4" onclick="loadDetails('Perfume 4','$55','images/perfume4.jpg')">
      </div>
      <button class="btn" onclick="loadLanding()">Back</button>
    `;
  }

  window.loadDetails = function(name, price, imgSrc) {
    floatingWindow.innerHTML = `
      <h2>${name}</h2>
      <img src="${imgSrc}" alt="${name}" style="width:150px; margin:10px 0;">
      <p>Price: ${price}</p>
      <button class="btn" onclick="loadConfirmation('${name}', '${price}', '${imgSrc}')">Select</button>
      <button class="btn" onclick="loadOptions()">Cancel</button>
    `;
  }

  window.loadConfirmation = function(name, price, imgSrc) {
    floatingWindow.innerHTML = `
      <h2>Confirm Purchase</h2>
      <img src="${imgSrc}" alt="${name}" style="width:150px; margin:10px 0;">
      <p>${name}</p>
      <p>Price: ${price}</p>
      <div class="qr">
        <img src="images/qr.png" alt="QR Code" width="100">
      </div>
      <button class="btn" onclick="alert('Purchase Confirmed for ${name}!'); loadLanding()">Confirm</button>
      <button class="btn" onclick="loadDetails('${name}', '${price}', '${imgSrc}')">Back</button>
    `;
  }
});

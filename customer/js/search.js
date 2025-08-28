const searchInput = document.getElementById('productSearchInput');
const heroContent = document.getElementById('heroContent');
const searchResults = document.getElementById('searchResults');

// Function to open Bootstrap modal for a product
function openProductModal(productId) {
  const modal = new bootstrap.Modal(document.getElementById('productModal'));
  
  fetch('get_product_details.php?id=' + productId)
    .then(res => res.json())
    .then(data => {
      document.getElementById('productModalLabel').innerText = data.name;
      document.getElementById('productPrice').innerText = 'Rs ' + parseFloat(data.price).toFixed(2);
      document.getElementById('productCode').innerText = data.code;
      document.getElementById('productDesc').innerText = data.description;

      const carouselInner = document.getElementById('modalCarouselInner');
      carouselInner.innerHTML = '';
      data.images.forEach((img, i) => {
        const item = document.createElement('div');
        item.className = 'carousel-item' + (i === 0 ? ' active' : '');
        item.innerHTML = `<img src="${img}" class="d-block w-100" style="height: 400px; object-fit: cover; border-radius: 10px;">`;
        carouselInner.appendChild(item);
      });

      const sizesDiv = document.getElementById('productSizes');
      sizesDiv.innerHTML = '';
      data.sizes.forEach(size => {
        const label = document.createElement('label');
        label.className = 'me-2';
        label.innerHTML = `<input type="radio" name="size" value="${size}"> ${size}`;
        sizesDiv.appendChild(label);
      });

      modal.show();
    })
    .catch(err => console.error(err));
}

// Search functionality
searchInput.addEventListener('input', () => {
  const query = searchInput.value.toLowerCase();
  searchResults.innerHTML = "";

  if (query) {
    heroContent.style.display = "none";
    searchResults.style.display = "flex";
  } else {
    heroContent.style.display = "block";
    searchResults.style.display = "none";
    return;
  }

  const allProducts = document.querySelectorAll('.product-card .product-trigger');
  let matchesFound = false;
  const addedIds = new Set();

  allProducts.forEach(trigger => {
    const card = trigger.closest('.product-card');
    const productName = card.querySelector('h4').innerText.toLowerCase();
    const productId = trigger.dataset.id;

    if (productName.includes(query) && !addedIds.has(productId)) {
      const clone = card.cloneNode(true);
      clone.style.flex = "0 0 auto";
      clone.style.cursor = "pointer";

      // Connect cloned card to product modal
      clone.querySelector('.product-trigger').addEventListener('click', () => openProductModal(productId));

      searchResults.appendChild(clone);
      addedIds.add(productId);
      matchesFound = true;
    }
  });

  if (!matchesFound) {
    const noResult = document.createElement('div');
    noResult.style.flex = "0 0 100%";
    noResult.style.textAlign = "center";
    noResult.style.color = "#fff";
    noResult.style.fontSize = "18px";
    noResult.style.padding = "50px 0";
    noResult.textContent = "No matching products found.";
    searchResults.appendChild(noResult);
  }
});
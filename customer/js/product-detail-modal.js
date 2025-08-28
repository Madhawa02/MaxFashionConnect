// Image hover slide animation
  document.querySelectorAll('.image-stack').forEach(stack => {
    let images = stack.querySelectorAll('img');
    let index = 0;
    let interval;

    stack.addEventListener('mouseenter', () => {
      interval = setInterval(() => {
        images.forEach(img => img.classList.remove('active'));
        index = (index + 1) % images.length;
        images[index].classList.add('active');
      }, 1500);
    });

    stack.addEventListener('mouseleave', () => {
      clearInterval(interval);
      images.forEach(img => img.classList.remove('active'));
      images[0].classList.add('active');
      index = 0;
    });
  });

  // Product Modal Trigger
  document.querySelectorAll('.product-trigger').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const modal = new bootstrap.Modal(document.getElementById('productModal'));
      const productId = trigger.dataset.id;

      // Fetch product details via AJAX
      fetch('get_product_details.php?id=' + productId)
        .then(res => res.json())
        .then(data => {
          // Set modal content
          document.getElementById('productModalLabel').innerText = data.name;
          document.getElementById('productPrice').innerText = 'Rs ' + parseFloat(data.price).toFixed(2);
          document.getElementById('productCode').innerText = data.code;
          document.getElementById('productDesc').innerText = data.description;

          // Set carousel images
          const carouselInner = document.getElementById('modalCarouselInner');
          carouselInner.innerHTML = '';
          data.images.forEach((img, i) => {
            const item = document.createElement('div');
            item.className = 'carousel-item' + (i === 0 ? ' active' : '');
            item.innerHTML = `<img src="${img}" class="d-block w-100" style="height: 400px; object-fit: cover; border-radius: 10px;">`;
            carouselInner.appendChild(item);
          });

          // Set available sizes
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
    });
  });
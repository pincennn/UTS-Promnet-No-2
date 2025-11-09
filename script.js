document.addEventListener("DOMContentLoaded", function () {
  const filterButtons = document.querySelectorAll(".filter-btn");
  const cards = document.querySelectorAll(".card-item");

  filterButtons.forEach((btn) => {
    btn.addEventListener("click", function () {
      filterButtons.forEach((b) => b.classList.remove("active"));
      this.classList.add("active");

      const filter = this.dataset.filter.toLowerCase();

      cards.forEach((card) => {
        const category = card.dataset.category.toLowerCase();
        card.style.display =
          filter === "all" || category === filter ? "block" : "none";
      });
    });
  });

  const addCartButtons = document.querySelectorAll(".add-cart");
  const cartBody = document.getElementById("cart-body");
  const cartTotal = document.getElementById("cart-total");
  let cart = [];

  function rupiah(num) {
    return "Rp " + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  function updateCart() {
    cartBody.innerHTML = "";
    let total = 0;

    cart.forEach((item, index) => {
      total += item.price;
      cartBody.innerHTML += `
      <tr>
        <td>${item.name}</td>
        <td class="price">${rupiah(item.price)}
        <button class="remove-btn" data-index="${index}">Hapus</button></td>
      </tr>`;
    });

    cartTotal.textContent = `Total: ${rupiah(total)}`;

    document.querySelectorAll(".remove-btn").forEach((btn) => {
      btn.addEventListener("click", function () {
        Swal.fire({
          title: "Apakah kamu yakin?",
          icon: "warning",
          showCancelButton: true,
          confirmButtonText: "Hapus",
          cancelButtonText: "Batal",
        }).then((res) => {
          if (res.isConfirmed) {
            cart.splice(this.dataset.index, 1);
            updateCart();
          }
        });
      });
    });
  }

  addCartButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const name = this.parentElement.querySelector("h4").textContent;
      const price = parseInt(
        this.parentElement
          .querySelector(".price")
          .textContent.replace(/[^\d]/g, "")
      );

      if (cart.some((item) => item.name === name)) {
        return Swal.fire("Produk sudah ada!", "", "warning");
      }

      cart.push({ name, price });
      updateCart();
      Swal.fire("Ditambahkan!", "", "success");
    });
  });
});

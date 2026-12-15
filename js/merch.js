let cart = [];

function addToCart(name, price, image) {

    const item = cart.find(product => product.name === name);

    if (item) {
        item.quantity++;
    } else {
        cart.push({
            name: name,
            price: price,
            image: image,
            quantity: 1
        });
    }

    updateCart();
}

function removeFromCart(name) {

    cart = cart.filter(product => product.name !== name);

    updateCart();
}

function changeQuantity(name, amount) {

    const item = cart.find(product => product.name === name);

    if (item) {

        item.quantity += amount;

        if (item.quantity <= 0) {
            removeFromCart(name);
            return;
        }
    }

    updateCart();
}

function updateCart() {

    const cartItems = document.getElementById("cart-items");
    const cartTotal = document.getElementById("cart-total");
    const cartCount = document.getElementById("cart-count");
    const cartQuantity = document.getElementById("cart-quantity");

    if (!cartItems || !cartTotal || !cartCount) return;

    cartItems.innerHTML = "";

    let total = 0;
    let quantity = 0;

    cart.forEach(product => {

        const subtotal = product.price * product.quantity;

        total += subtotal;
        quantity += product.quantity;

        const li = document.createElement("li");

        li.className = "cart-item";

        li.innerHTML = `

            <img src="${product.image}"
                 alt="${product.name}">

            <div class="cart-details">

                <h5>${product.name}</h5>

                <p>Price: €${product.price.toFixed(2)}</p>

                <div class="cart-controls">

                    <button type="button"
                            onclick="changeQuantity('${product.name}', -1)">
                        -
                    </button>

                    <span>${product.quantity}</span>

                    <button type="button"
                            onclick="changeQuantity('${product.name}', 1)">
                        +
                    </button>

                </div>

                <p>
                    <strong>
                        Subtotal: €${subtotal.toFixed(2)}
                    </strong>
                </p>

                <button type="button"
                        onclick="removeFromCart('${product.name}')">
                    Remove
                </button>

            </div>

        `;

        cartItems.appendChild(li);

    });

    cartTotal.textContent = total.toFixed(2);

    cartCount.textContent = quantity;

    if (cartQuantity) {
        cartQuantity.textContent = quantity;
    }

    if (cart.length === 0) {

        cartItems.innerHTML =
            "<li>Your shopping basket is empty.</li>";

    }
}

document.addEventListener("DOMContentLoaded", updateCart);
const filterButtons = document.querySelectorAll(
    "#merch-filters [data-filter]"
);

const productColumns = document.querySelectorAll(
    "#merch-products > [data-category]"
);

filterButtons.forEach(button => {

    button.addEventListener("click", () => {

        const selectedCategory = button.dataset.filter;

        const productColumns = document.querySelectorAll(
            "#merch-products > [data-category]"
        );

        productColumns.forEach(column => {

            const shouldShow = selectedCategory === "all" ||
                column.dataset.category === selectedCategory;

            column.hidden = !shouldShow;

        });

        filterButtons.forEach(filterButton => {

            const isSelected = filterButton === button;

            filterButton.classList.toggle("active", isSelected);

            filterButton.setAttribute(
                "aria-pressed", String(isSelected)
            );

        });

    });
});

function updateMerchList() {

    fetch("get_merch.php")

        .then(response => response.text())

        .then(data => {

            document.getElementById("merch-products")
                .innerHTML = data;

        });

}

updateMerchList();
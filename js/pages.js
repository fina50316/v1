// KIWI TRAILS：PHP/MySQL 會員、留言與展示訂單。
document.addEventListener("DOMContentLoaded", () => {
  const postForm = async (url, data) => {
    const response = await fetch(url, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      credentials: "same-origin",
      body: JSON.stringify(data)
    });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error(result.message || "操作失敗。");
    return result;
  };

  const messageForm = document.getElementById("messageForm");
  if (messageForm) messageForm.addEventListener("submit", async event => {
    event.preventDefault();
    if (!messageForm.reportValidity()) return;
    const feedback = document.getElementById("messageFeedback");
    const data = Object.fromEntries(new FormData(messageForm).entries());
    try {
      const result = await postForm("php/message_add.php", data);
      feedback.textContent = result.message;
      messageForm.reset();
    } catch (error) { feedback.textContent = error.message; }
  });

  document.querySelectorAll("[data-member-tab]").forEach(tab => tab.addEventListener("click", () => {
    document.querySelectorAll("[data-member-tab]").forEach(x => x.classList.toggle("active", x === tab));
    const register = tab.dataset.memberTab === "register";
    document.getElementById("loginForm").hidden = register;
    document.getElementById("registerForm").hidden = !register;
  }));

  const login = document.getElementById("loginForm");
  if (login) login.addEventListener("submit", async event => {
    event.preventDefault();
    if (!login.reportValidity()) return;
    const feedback = document.getElementById("loginFeedback");
    try {
      const result = await postForm("php/login.php", {
        email: document.getElementById("loginEmail").value,
        password: document.getElementById("loginPassword").value
      });
      feedback.textContent = result.message + "，你好，" + result.member.name + "！";
      login.reset();
    } catch (error) { feedback.textContent = error.message; }
  });

  const register = document.getElementById("registerForm");
  if (register) register.addEventListener("submit", async event => {
    event.preventDefault();
    if (!register.reportValidity()) return;
    const feedback = document.getElementById("registerFeedback");
    try {
      const result = await postForm("php/register.php", {
        name: document.getElementById("registerName").value,
        email: document.getElementById("registerEmail").value,
        password: document.getElementById("registerPassword").value
      });
      feedback.textContent = result.message;
      register.reset();
    } catch (error) { feedback.textContent = error.message; }
  });

  const logout = document.getElementById("logoutBtn");
  if (logout) logout.addEventListener("click", async () => {
    const feedback = document.getElementById("loginFeedback") || document.getElementById("registerFeedback");
    try {
      const response = await fetch("php/logout.php", { credentials: "same-origin" });
      const result = await response.json();
      if (feedback) feedback.textContent = result.message;
    } catch (error) { if (feedback) feedback.textContent = "登出失敗，請稍後再試。"; }
  });

  const cartList = document.getElementById("cartList");
  if (!cartList) return;
  const readCart = () => {
    try { return JSON.parse(localStorage.getItem("kiwiCart") || "[]"); }
    catch { return []; }
  };
  const safe = value => String(value ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
  const money = n => "NT$ " + Number(n || 0).toLocaleString("zh-TW");
  const todayISO = () => {
    const now = new Date();
    return new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0,10);
  };
  const render = () => {
    const cart = readCart(), today = todayISO();
    cartList.innerHTML = cart.length ? cart.map((item,i) => {
      const quantity = Math.max(1, Number(item.quantity || 1));
      return `<article class="cart-row">
        <img src="${safe(item.image || 'img/about.jpg')}" alt="">
        <div class="cart-row-main">
          <h4>${safe(item.name || '旅遊商品')}</h4><p>${safe(item.city || '')}</p>
          <div class="cart-item-controls">
            <label class="cart-date-control">體驗日期
              <input type="date" data-cart-date="${i}" min="${today}" value="${safe(item.experienceDate || '')}">
            </label>
            <div class="cart-quantity-control" aria-label="商品數量">
              <button type="button" data-quantity-change="-1" data-cart-index="${i}" aria-label="減少數量">−</button>
              <input type="number" min="1" max="99" value="${quantity}" data-cart-quantity="${i}" aria-label="數量">
              <button type="button" data-quantity-change="1" data-cart-index="${i}" aria-label="增加數量">＋</button>
            </div>
            <button type="button" class="cart-remove" data-remove-cart="${i}">移除此商品</button>
          </div>
        </div>
        <strong class="cart-price">${money(Number(item.price || 0)*quantity)}</strong>
      </article>`;
    }).join("") : '<p class="empty-state">購物車目前是空的，先去探索旅遊商品吧！</p>';
    const total = cart.reduce((sum,x) => sum + Number(x.price || 0)*Math.max(1,Number(x.quantity || 1)), 0);
    document.getElementById("cartSubtotal").textContent = money(total);
    document.getElementById("cartTotal").textContent = money(total);
  };
  const saveCart = cart => { localStorage.setItem("kiwiCart", JSON.stringify(cart)); render(); };

  cartList.addEventListener("click", event => {
    const removeButton = event.target.closest("[data-remove-cart]");
    if (removeButton) {
      const cart = readCart(); cart.splice(Number(removeButton.dataset.removeCart),1); saveCart(cart); return;
    }
    const quantityButton = event.target.closest("[data-quantity-change]");
    if (quantityButton) {
      const cart = readCart(), index = Number(quantityButton.dataset.cartIndex);
      if (!cart[index]) return;
      cart[index].quantity = Math.min(99, Math.max(1, Number(cart[index].quantity || 1) + Number(quantityButton.dataset.quantityChange)));
      saveCart(cart);
    }
  });
  cartList.addEventListener("change", event => {
    const dateInput = event.target.closest("[data-cart-date]");
    const quantityInput = event.target.closest("[data-cart-quantity]");
    const cart = readCart();
    if (dateInput) {
      const index = Number(dateInput.dataset.cartDate); if (!cart[index]) return;
      cart[index].experienceDate = dateInput.value; localStorage.setItem("kiwiCart", JSON.stringify(cart)); return;
    }
    if (quantityInput) {
      const index = Number(quantityInput.dataset.cartQuantity); if (!cart[index]) return;
      cart[index].quantity = Math.min(99, Math.max(1, Number(quantityInput.value) || 1)); saveCart(cart);
    }
  });
  document.getElementById("clearCartBtn")?.addEventListener("click", () => {
    localStorage.removeItem("kiwiCart"); render();
  });
  document.getElementById("demoCheckoutBtn")?.addEventListener("click", async () => {
    const cart = readCart(), feedback = document.getElementById("cartFeedback");
    if (!cart.length) { feedback.textContent = "購物車目前沒有商品。"; return; }
    try {
      const result = await postForm("php/order_create.php", {items: cart});
      feedback.textContent = result.message + " 訂單編號：" + result.order_no;
      localStorage.removeItem("kiwiCart"); render();
    } catch (error) { feedback.textContent = error.message; }
  });
  render();
});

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

  fetch("php/session.php", {credentials:"same-origin"}).then(r=>r.json()).then(s=>{ if(s.success && s.member && s.member.role==="admin"){ const link=document.getElementById("adminEntry"); if(link) link.hidden=false; } }).catch(()=>{});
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
      feedback.textContent = result.message + "，你好，" + result.member.name + "！";\n      if (result.member.role === "admin") { const link=document.getElementById("adminEntry"); if(link) link.hidden=false; }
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
    try {
      const value = JSON.parse(localStorage.getItem("kiwiCart") || "[]");
      return Array.isArray(value) ? value : [];
    } catch {
      return [];
    }
  };
  const saveCartData = cart => localStorage.setItem("kiwiCart", JSON.stringify(cart));
  const safe = value => String(value ?? "").replace(/[&<>"']/g, c => ({
    "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#39;"
  }[c]));
  const money = value => "NT$ " + Number(value || 0).toLocaleString("zh-TW");
  const todayISO = () => {
    const now = new Date();
    return new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  };
  const getQuantity = item => Math.min(99, Math.max(1, parseInt(item.quantity, 10) || 1));

  const updateTotals = cart => {
    const total = cart.reduce((sum, item) => sum + Number(item.price || 0) * getQuantity(item), 0);
    document.getElementById("cartSubtotal").textContent = money(total);
    document.getElementById("cartTotal").textContent = money(total);
  };

  const render = () => {
    const cart = readCart();
    const today = todayISO();

    if (!cart.length) {
      cartList.innerHTML = '<p class="empty-state">購物車目前是空的，先去探索旅遊商品吧！</p>';
      updateTotals([]);
      return;
    }

    cartList.innerHTML = cart.map((item, index) => {
      const quantity = getQuantity(item);
      return `<article class="cart-row" data-cart-row="${index}">
        <img src="${safe(item.image || "img/about.jpg")}" alt="${safe(item.name || "旅遊商品")}">
        <div class="cart-row-main">
          <h4>${safe(item.name || "旅遊商品")}</h4>
          <p>${safe(item.city || "")}</p>
          <div class="cart-item-controls">
            <label class="cart-date-control">
              <span>體驗日期</span>
              <input type="date" data-cart-date="${index}" min="${today}" value="${safe(item.experienceDate || "")}" aria-label="修改體驗日期">
            </label>
            <div class="cart-quantity-control">
              <span class="cart-control-label">數量</span>
              <button type="button" data-quantity-change="-1" data-cart-index="${index}" aria-label="減少數量">−</button>
              <input type="number" inputmode="numeric" min="1" max="99" step="1" value="${quantity}" data-cart-quantity="${index}" aria-label="商品數量">
              <button type="button" data-quantity-change="1" data-cart-index="${index}" aria-label="增加數量">＋</button>
            </div>
            <button type="button" class="cart-remove" data-remove-cart="${index}">移除此商品</button>
          </div>
        </div>
        <strong class="cart-price" data-cart-price="${index}">${money(Number(item.price || 0) * quantity)}</strong>
      </article>`;
    }).join("");

    updateTotals(cart);
  };

  const commitQuantity = (index, value) => {
    const cart = readCart();
    if (!cart[index]) return;
    cart[index].quantity = Math.min(99, Math.max(1, parseInt(value, 10) || 1));
    saveCartData(cart);
    render();
  };

  cartList.addEventListener("click", event => {
    const remove = event.target.closest("[data-remove-cart]");
    if (remove) {
      const cart = readCart();
      cart.splice(Number(remove.dataset.removeCart), 1);
      saveCartData(cart);
      render();
      return;
    }

    const stepButton = event.target.closest("[data-quantity-change]");
    if (stepButton) {
      const cart = readCart();
      const index = Number(stepButton.dataset.cartIndex);
      if (!cart[index]) return;
      commitQuantity(index, getQuantity(cart[index]) + Number(stepButton.dataset.quantityChange));
    }
  });

  cartList.addEventListener("change", event => {
    const dateInput = event.target.closest("[data-cart-date]");
    if (dateInput) {
      const cart = readCart();
      const index = Number(dateInput.dataset.cartDate);
      if (!cart[index]) return;
      if (dateInput.value && dateInput.value < todayISO()) {
        dateInput.value = cart[index].experienceDate || "";
        return;
      }
      cart[index].experienceDate = dateInput.value;
      saveCartData(cart);
      return;
    }

    const quantityInput = event.target.closest("[data-cart-quantity]");
    if (quantityInput) commitQuantity(Number(quantityInput.dataset.cartQuantity), quantityInput.value);
  });

  document.getElementById("clearCartBtn")?.addEventListener("click", () => {
    localStorage.removeItem("kiwiCart");
    render();
  });

  document.getElementById("demoCheckoutBtn")?.addEventListener("click", async () => {
    const cart = readCart();
    const feedback = document.getElementById("cartFeedback");
    if (!cart.length) {
      feedback.textContent = "購物車目前沒有商品。";
      return;
    }
    const missingDate = cart.some(item => !item.experienceDate);
    if (missingDate) {
      feedback.textContent = "請先為每項商品選擇體驗日期。";
      cartList.querySelector('[data-cart-date]:invalid, [data-cart-date][value=""]')?.focus();
      return;
    }
    try {
      const result = await postForm("php/order_create.php", {items: cart});
      feedback.textContent = result.message + " 訂單編號：" + result.order_no;
      localStorage.removeItem("kiwiCart");
      render();
    } catch (error) {
      feedback.textContent = error.message;
    }
  });

  render();
});
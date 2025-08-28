<div class="notification-panel" id="notificationPanel">
  <div class="notification-header">
    <div class="tabs">
      <span class="tab active" onclick="showTab('orders')">Order Updates</span>
      <span class="tab" onclick="showTab('replies')">Replies</span>
      <span class="tab" onclick="showTab('offers')">New Offers</span>
    </div>
    <span class="clear-all" onclick="clearAllNotifications()">Clear All</span>
  </div>

  <div class="notification-content">
    <div class="tab-content" id="orders">
      <div class="notification-item">📦 Your order #12345 has been delivered.
        <button class="clear-btn" onclick="this.parentElement.remove()">✖</button>
      </div>
    </div>

    <div class="tab-content" id="replies" style="display:none;">
      <div class="notification-item">📩 We’ve replied to your message.
        <button class="clear-btn" onclick="this.parentElement.remove()">✖</button>
      </div>
    </div>

    <div class="tab-content" id="offers" style="display:none;">
      <div class="notification-item">🎉 10% OFF on Skirts
        <button class="clear-btn" onclick="this.parentElement.remove()">✖</button>
      </div>
    </div>
  </div>
</div>
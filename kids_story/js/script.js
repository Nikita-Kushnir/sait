// Функция для инициализации всего JavaScript кода
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация табов в личном кабинете
    initTabs();
    
    // Инициализация обработчиков для корзины
    initCart();
    
    // Инициализация сортировки в каталоге
    initSorting();
});

// Функция для работы с табами
function initTabs() {
    const tabLinks = document.querySelectorAll('.tab-link');
    const tabContents = document.querySelectorAll('.tab-content');
    
    if (tabLinks.length > 0) {
        tabLinks.forEach(function(tab) {
            tab.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                
                // Убираем активный класс у всех табов и контента
                tabLinks.forEach(function(t) {
                    t.classList.remove('active');
                });
                
                tabContents.forEach(function(c) {
                    c.classList.remove('active');
                });
                
                // Добавляем активный класс к текущему табу и контенту
                this.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            });
        });
    }
}

// Функция для работы с корзиной
function initCart() {
    // Добавление товара в корзину
    const addToCartButtons = document.querySelectorAll('.btn-add-cart');
    addToCartButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            addToCart(productId, 1);
        });
    });
    
    // Обновление количества товара в корзине
    const quantityInputs = document.querySelectorAll('input[name^="quantity"]');
    quantityInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            const form = this.closest('form');
            if (form) {
                form.submit();
            }
        });
    });
}

// Функция для добавления товара в корзину через AJAX
function addToCart(productId, quantity = 1) {
    const button = document.querySelector(`.btn-add-cart[data-product-id="${productId}"]`);
    if (button) {
        button.classList.add('adding');
        button.textContent = 'Добавляем...';
    }
    
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Обновляем счетчик корзины в шапке
            updateCartCounter(data.cart_count);
            
            // Находим кнопку для этого товара
            const button = document.querySelector(`.btn-add-cart[data-product-id="${productId}"]`);
            if (button) {
                // Заменяем кнопку на отображение количества
                replaceButtonWithCounter(button, data.product_count);
            }
            
            // Показываем сообщение об успехе
            showMessage('Товар добавлен в корзину', 'success');
        } else {
            if (button) {
                button.classList.remove('adding');
                button.textContent = 'В корзину';
            }
            showMessage('Ошибка при добавлении товара', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (button) {
            button.classList.remove('adding');
            button.textContent = 'В корзину';
        }
        showMessage('Ошибка при добавлении товара', 'error');
    });
}

// Функция для обновления счетчика корзины
function updateCartCounter(count) {
    const counter = document.querySelector('.cart-counter');
    if (counter) {
        counter.textContent = count;
    }
}

// Функция для показа сообщений
function showMessage(text, type) {
    // Создаем элемент сообщения
    const message = document.createElement('div');
    message.className = 'message message-' + type;
    message.textContent = text;
    
    // Добавляем сообщение на страницу
    document.body.appendChild(message);
    
    // Удаляем сообщение через 3 секунды
    setTimeout(function() {
        message.remove();
    }, 3000);
}

// Функция для инициализации сортировки
function initSorting() {
    const sortSelect = document.getElementById('sort-select');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            // Здесь будет код для сортировки товаров
            // В реальном проекте это может быть перенаправление на URL с параметром сортировки
            // или AJAX-запрос для обновления списка товаров
            console.log('Сортировка по: ' + this.value);
        });
    }
}

// Функция для валидации форм
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    
    inputs.forEach(function(input) {
        if (!input.value.trim()) {
            isValid = false;
            highlightError(input);
        } else {
            removeHighlightError(input);
        }
    });
    
    return isValid;
}

// Функция для подсветки ошибки
function highlightError(element) {
    element.classList.add('error');
}

// Функция для удаления подсветки ошибки
function removeHighlightError(element) {
    element.classList.remove('error');
}

// Функция для замены кнопки на счетчик
function replaceButtonWithCounter(button, count) {
    const productId = button.getAttribute('data-product-id');
    const container = button.closest('.product-actions') || button.parentElement;
    
    // Создаем элемент счетчика
    const counterHtml = `
        <div class="quantity-counter" data-product-id="${productId}">
            <button class="quantity-btn minus-btn" data-action="decrease">-</button>
            <span class="quantity-number">${count}</span>
            <button class="quantity-btn plus-btn" data-action="increase">+</button>
        </div>
    `;
    
    // Заменяем кнопку на счетчик
    const detailsButton = container.querySelector('.btn-details');
    container.innerHTML = detailsButton.outerHTML + counterHtml;
    
    // Добавляем обработчики для кнопок +/-
    const minusBtn = container.querySelector('.minus-btn');
    const plusBtn = container.querySelector('.plus-btn');
    
    minusBtn.addEventListener('click', function() {
        updateQuantity(productId, -1);
    });
    
    plusBtn.addEventListener('click', function() {
        updateQuantity(productId, 1);
    });
    
    // Добавляем обработчик для кнопки "Подробнее"
    const newDetailsButton = container.querySelector('.btn-details');
    newDetailsButton.addEventListener('click', function(e) {
        e.preventDefault();
        window.location.href = this.href;
    });
}
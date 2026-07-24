/*
This file controls the dynamic catalogue, quote form, and product recommendation form.
It reads product information and changes the page without reloading it.
*/

async function loadStoreProducts() {
    const response = await fetch('api/products.php');
    if (!response.ok) throw new Error('The products could not be loaded.');
    return response.json();
}

function cad(amount) {
    return new Intl.NumberFormat('en-CA', {style:'currency', currency:'CAD'}).format(amount);
}

// This waits until the HTML page is ready.
document.addEventListener('DOMContentLoaded', async function () {
    const quoteForm = document.getElementById('quote-form');
    const recommendationForm = document.getElementById('recommendation-form');
    if (!quoteForm && !recommendationForm) return;

    try {
        const products = await loadStoreProducts();

        if (quoteForm) {
            const productSelect = document.getElementById('quote-product');
            const optionAreas = document.getElementById('quote-options');
            const result = document.getElementById('quote-result');

            products.forEach(function (product) {
                const option = document.createElement('option');
                option.value = product.id;
                option.textContent = `${product.name} - ${cad(Number(product.price))}`;
                productSelect.appendChild(option);
            });

            function drawOptions() {
                const product = products.find(item => String(item.id) === productSelect.value);
                optionAreas.innerHTML = product.options.map(function (group, groupIndex) {
                    const choices = group.values.map(function (value, valueIndex) {
                        return `<option value="${valueIndex}">${value.label}${Number(value.extra_price) ? ' (+' + cad(Number(value.extra_price)) + ')' : ''}</option>`;
                    }).join('');
                    return `<div><label for="q-option-${groupIndex}">${group.name}</label><select id="q-option-${groupIndex}" data-group="${groupIndex}">${choices}</select></div>`;
                }).join('');
            }

            productSelect.addEventListener('change', drawOptions);
            drawOptions();

            quoteForm.addEventListener('submit', function (event) {
                event.preventDefault();
                const product = products.find(item => String(item.id) === productSelect.value);
                let unit = Number(product.price);
                const choices = [];
                optionAreas.querySelectorAll('select').forEach(function (select) {
                    const group = product.options[Number(select.dataset.group)];
                    const value = group.values[Number(select.value)];
                    unit += Number(value.extra_price);
                    choices.push(`${group.name}: ${value.label}`);
                });
                const quantity = Math.max(1, Number(document.getElementById('quote-quantity').value));
                const delivery = Number(document.getElementById('quote-delivery').value);
                const subtotal = unit * quantity + delivery;
                const tax = subtotal * 0.13;
                result.innerHTML = `<h2>Estimated quote</h2><p><strong>${product.name}</strong></p><p>${choices.join('<br>')}</p><p>Subtotal: ${cad(subtotal)}</p><p>Ontario tax: ${cad(tax)}</p><p class="price">Total: ${cad(subtotal + tax)}</p>`;
            });
        }

        if (recommendationForm) {
            recommendationForm.addEventListener('submit', function (event) {
                event.preventDefault();
                const category = document.getElementById('need-category').value;
                const budget = Number(document.getElementById('need-budget').value);
                const priority = document.getElementById('main-priority').value.toLowerCase();
                const area = document.getElementById('recommendation-result');

                const matches = products.filter(function (product) {
                    return (category === 'Any' || product.category === category)
                        && Number(product.price) <= budget;
                }).sort(function (a,b) {
                    const aScore = (a.description + ' ' + a.category).toLowerCase().includes(priority) ? 1 : 0;
                    const bScore = (b.description + ' ' + b.category).toLowerCase().includes(priority) ? 1 : 0;
                    return bScore - aScore || Number(a.price) - Number(b.price);
                }).slice(0,3);

                area.innerHTML = matches.length ? matches.map(function (product) {
                    return `<article class="product-card"><img src="${product.image}" alt="Photo of ${product.name}"><h3>${product.name}</h3><p>${product.description}</p><p class="price">${cad(Number(product.price))}</p><a class="button" href="product.php?id=${product.id}">View product</a></article>`;
                }).join('') : '<p>No product matched. Try a larger budget or Any category.</p>';
            });
        }
    } catch (error) {
        const area = document.getElementById('quote-result') || document.getElementById('recommendation-result');
        if (area) area.textContent = error.message;
    }
});

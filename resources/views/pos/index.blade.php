@extends('layouts.app')

@section('title', 'Punto de Venta')

@section('extra-styles')
<style>
    .pos-grid { display: grid; grid-template-columns: 1fr 360px; gap: 20px; }
    @media(max-width:800px){ .pos-grid { grid-template-columns: 1fr; } }

    /* Productos */
    .prod-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 12px;
    }

    .prod-card {
        background: #fff;
        border: 2px solid #f0e0e0;
        border-radius: 12px;
        padding: 16px 12px;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s, box-shadow .2s, transform .15s;
        user-select: none;
    }
    .prod-card:hover {
        border-color: #c0392b;
        box-shadow: 0 4px 12px rgba(192,57,43,.18);
        transform: translateY(-2px);
    }
    .prod-card:active { transform: scale(.97); }
    .prod-card .emoji { font-size: 2rem; margin-bottom: 6px; display: block; }
    .prod-card .pname { font-weight: 600; font-size: .88rem; color: #333; line-height: 1.3; }
    .prod-card .pprice { color: #c0392b; font-weight: 700; font-size: 1rem; margin-top: 4px; }
    .prod-card .ptype { font-size: .75rem; color: #888; margin-top: 2px; }

    .tipo-header {
        font-size: .85rem;
        font-weight: 700;
        color: #922b21;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 18px 0 10px;
        padding-left: 4px;
        border-left: 3px solid #c0392b;
        padding-left: 8px;
    }

    /* Carrito */
    .cart-panel {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 1px 6px rgba(0,0,0,.1);
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 90px);
        position: sticky;
        top: 74px;
    }

    .cart-header {
        background: #c0392b;
        color: #fff;
        padding: 14px 18px;
        border-radius: 12px 12px 0 0;
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cart-body { flex: 1; overflow-y: auto; padding: 14px; }

    .cart-empty {
        text-align: center;
        color: #bbb;
        padding: 40px 0;
        font-size: .95rem;
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .cart-item-name { flex: 1; font-size: .88rem; font-weight: 600; }
    .cart-item-sub  { font-size: .8rem; color: #888; }

    .qty-ctrl {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .qty-btn {
        width: 26px; height: 26px;
        border-radius: 50%;
        border: 2px solid #c0392b;
        background: transparent;
        color: #c0392b;
        font-weight: 700;
        cursor: pointer;
        font-size: 1rem;
        display: flex; align-items: center; justify-content: center;
        transition: background .2s, color .2s;
    }
    .qty-btn:hover { background: #c0392b; color: #fff; }
    .qty-num { font-weight: 700; min-width: 20px; text-align: center; }

    .cart-item-price { font-weight: 700; color: #c0392b; font-size: .93rem; min-width: 70px; text-align: right; }

    .cart-footer {
        border-top: 2px solid #f0e0e0;
        padding: 14px;
    }

    .cart-total {
        display: flex;
        justify-content: space-between;
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 14px;
    }

    /* Cliente selector */
    .cliente-section {
        background: #fdf7f7;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 14px;
    }
    .cliente-section label {
        font-size: .82rem;
        font-weight: 700;
        color: #922b21;
        margin-bottom: 6px;
    }

    .autocomplete-wrap { position: relative; }
    #clienteInput {
        width: 100%;
        padding: 7px 11px;
        border: 2px solid #e0d0d0;
        border-radius: 7px;
        font-size: .88rem;
    }
    #clienteInput:focus { border-color: #c0392b; outline: none; }

    .autocomplete-list {
        position: absolute;
        top: 100%;
        left: 0; right: 0;
        background: #fff;
        border: 2px solid #e0d0d0;
        border-radius: 0 0 8px 8px;
        z-index: 50;
        max-height: 180px;
        overflow-y: auto;
        display: none;
    }
    .autocomplete-list li {
        padding: 8px 12px;
        cursor: pointer;
        font-size: .88rem;
        list-style: none;
        border-bottom: 1px solid #f5f5f5;
    }
    .autocomplete-list li:hover { background: #fdf0f0; }

    .cliente-selected {
        background: #d4edda;
        border-radius: 6px;
        padding: 6px 10px;
        font-size: .85rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 6px;
    }
    .cliente-selected button {
        border: none;
        background: none;
        color: #721c24;
        cursor: pointer;
        font-weight: 700;
        font-size: 1rem;
    }
</style>
@endsection

@section('content')

<div style="margin-bottom:16px; display:flex; align-items:center; justify-content:space-between;">
    <h1 style="font-size:1.4rem; color:#922b21; font-weight:800;">🛒 Punto de Venta</h1>
    <span style="font-size:.85rem; color:#888;">{{ now()->format('d/m/Y H:i') }}</span>
</div>

<div class="pos-grid">

    {{-- PANEL IZQUIERDO: Productos --}}
    <div>
        @php
            $tipoLabels = ['empanada' => '🥟 Empanadas', 'papa_rellena' => '🥔 Papas Rellenas'];
            $porTipo = $productos->groupBy('tipo');
        @endphp

        @foreach($porTipo as $tipo => $lista)
            <div class="tipo-header">{{ $tipoLabels[$tipo] ?? $tipo }}</div>
            <div class="prod-grid">
                @foreach($lista as $p)
                    <div class="prod-card" onclick="agregarItem({{ $p->id }}, '{{ addslashes($p->nombre) }}', {{ $p->precio }})">
                        <span class="emoji">{{ $tipo === 'empanada' ? '🥟' : '🥔' }}</span>
                        <div class="pname">{{ $p->nombre }}</div>
                        <div class="pprice">${{ number_format($p->precio, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    {{-- PANEL DERECHO: Carrito --}}
    <div>
        <div class="cart-panel">
            <div class="cart-header">🛒 Orden actual <span id="cartCount" style="margin-left:auto; background:rgba(255,255,255,.25); border-radius:20px; padding:2px 10px; font-size:.85rem;">0</span></div>

            <div class="cart-body">
                <div class="cart-empty" id="cartEmpty">Selecciona productos para comenzar</div>
                <div id="cartItems"></div>
            </div>

            <div class="cart-footer">
                {{-- Selector cliente --}}
                <div class="cliente-section">
                    <label>👤 Cliente</label>
                    <div style="display:flex; gap:8px; margin-bottom:6px;">
                        <label style="font-weight:400; font-size:.82rem; display:flex; align-items:center; gap:5px; cursor:pointer;">
                            <input type="radio" name="tipoCliente" value="mostrador" checked onchange="toggleCliente('mostrador')"> Mostrador
                        </label>
                        <label style="font-weight:400; font-size:.82rem; display:flex; align-items:center; gap:5px; cursor:pointer;">
                            <input type="radio" name="tipoCliente" value="especifico" onchange="toggleCliente('especifico')"> Cliente específico
                        </label>
                    </div>
                    <div id="clienteSearch" style="display:none;">
                        <div class="autocomplete-wrap">
                            <input type="text" id="clienteInput" placeholder="Buscar por nombre o documento..." autocomplete="off">
                            <ul class="autocomplete-list" id="clienteList"></ul>
                        </div>
                        <div id="clienteSelected" style="display:none;"></div>
                    </div>
                </div>

                <div class="cart-total">
                    <span>TOTAL</span>
                    <span id="cartTotal">$0</span>
                </div>

                <form method="POST" action="{{ route('pos.vender') }}" id="ventaForm">
                    @csrf
                    <input type="hidden" name="cliente_id" id="hiddenClienteId">
                    <div id="hiddenItems"></div>
                    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; font-size:1rem; padding:13px;" id="btnVender" disabled>
                        ✅ Registrar Venta
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
let cart = {}; // { id: { nombre, precio, cantidad } }

function fmt(n) {
    return '$' + Number(n).toLocaleString('es-CO');
}

function agregarItem(id, nombre, precio) {
    if (!cart[id]) {
        cart[id] = { nombre, precio, cantidad: 0 };
    }
    cart[id].cantidad++;
    renderCart();
}

function cambiarCant(id, delta) {
    if (!cart[id]) return;
    cart[id].cantidad += delta;
    if (cart[id].cantidad <= 0) delete cart[id];
    renderCart();
}

function renderCart() {
    const ids = Object.keys(cart);
    const empty = document.getElementById('cartEmpty');
    const itemsDiv = document.getElementById('cartItems');
    const btnVender = document.getElementById('btnVender');
    const hiddenItems = document.getElementById('hiddenItems');
    const cartCount = document.getElementById('cartCount');

    if (ids.length === 0) {
        empty.style.display = '';
        itemsDiv.innerHTML = '';
        document.getElementById('cartTotal').textContent = '$0';
        btnVender.disabled = true;
        hiddenItems.innerHTML = '';
        cartCount.textContent = '0';
        return;
    }

    empty.style.display = 'none';
    btnVender.disabled = false;

    let html = '';
    let total = 0;
    let totalItems = 0;
    let inputsHtml = '';

    ids.forEach(id => {
        const item = cart[id];
        const sub = item.precio * item.cantidad;
        total += sub;
        totalItems += item.cantidad;

        html += `
        <div class="cart-item">
            <div style="flex:1">
                <div class="cart-item-name">${item.nombre}</div>
                <div class="cart-item-sub">${fmt(item.precio)} c/u</div>
            </div>
            <div class="qty-ctrl">
                <button class="qty-btn" onclick="cambiarCant(${id}, -1)">−</button>
                <span class="qty-num">${item.cantidad}</span>
                <button class="qty-btn" onclick="cambiarCant(${id}, +1)">+</button>
            </div>
            <div class="cart-item-price">${fmt(sub)}</div>
        </div>`;

        inputsHtml += `<input type="hidden" name="items[${id}][id]" value="${id}">
                       <input type="hidden" name="items[${id}][cant]" value="${item.cantidad}">`;
    });

    itemsDiv.innerHTML = html;
    document.getElementById('cartTotal').textContent = fmt(total);
    hiddenItems.innerHTML = inputsHtml;
    cartCount.textContent = totalItems;
}

// Cliente específico
let selectedClienteId = null;

function toggleCliente(tipo) {
    const search = document.getElementById('clienteSearch');
    const hiddenId = document.getElementById('hiddenClienteId');
    if (tipo === 'especifico') {
        search.style.display = '';
    } else {
        search.style.display = 'none';
        selectedClienteId = null;
        hiddenId.value = '';
        document.getElementById('clienteInput').value = '';
        document.getElementById('clienteSelected').style.display = 'none';
    }
}

let searchTimeout;
document.getElementById('clienteInput').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const q = this.value.trim();
    if (q.length < 2) {
        document.getElementById('clienteList').style.display = 'none';
        return;
    }
    searchTimeout = setTimeout(() => {
        fetch(`{{ route('pos.buscarCliente') }}?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                const list = document.getElementById('clienteList');
                if (data.length === 0) {
                    list.style.display = 'none';
                    return;
                }
                list.innerHTML = data.map(c =>
                    `<li onclick="selectCliente(${c.id}, '${c.nombre.replace(/'/g,"\\'")} (${c.tipo_documento}: ${c.numero_documento})')">
                        ${c.nombre} <small style="color:#888">${c.tipo_documento} ${c.numero_documento}</small>
                    </li>`
                ).join('');
                list.style.display = '';
            });
    }, 300);
});

function selectCliente(id, label) {
    selectedClienteId = id;
    document.getElementById('hiddenClienteId').value = id;
    document.getElementById('clienteInput').value = '';
    document.getElementById('clienteList').style.display = 'none';
    const sel = document.getElementById('clienteSelected');
    sel.style.display = '';
    sel.innerHTML = `<div class="cliente-selected">
        <span>👤 ${label}</span>
        <button type="button" onclick="limpiarCliente()">✕</button>
    </div>`;
}

function limpiarCliente() {
    selectedClienteId = null;
    document.getElementById('hiddenClienteId').value = '';
    document.getElementById('clienteSelected').style.display = 'none';
}

// Cerrar lista al hacer click fuera
document.addEventListener('click', function(e) {
    if (!e.target.closest('.autocomplete-wrap')) {
        document.getElementById('clienteList').style.display = 'none';
    }
});
</script>
@endsection

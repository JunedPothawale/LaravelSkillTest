<!DOCTYPE html>
<html>

<head>
    <title>Laravel Product Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .card {
            border-radius: 12px;
        }

        .table thead {
            position: sticky;
            top: 0;
            background: white;
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .empty-state {
            text-align: center;
            padding: 20px;
            color: #888;
        }
    </style>
</head>

<body class="p-4">

    <div class="container">

        <!-- FORM CARD -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="mb-3">Add Product</h4>

                <form id="form">
                    <input type="hidden" id="index">

                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <input type="text" id="name" class="form-control" placeholder="Product Name">
                        </div>

                        <div class="col-md-3 mb-2">
                            <input type="number" id="qty" class="form-control" placeholder="Quantity">
                        </div>

                        <div class="col-md-3 mb-2">
                            <input type="number" id="price" class="form-control" placeholder="Price"
                                step="0.01">
                        </div>

                        <div class="col-md-2 mb-2 d-grid">
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </div>

                    <div id="errorBox" class="text-danger small mt-2"></div>
                </form>
            </div>
        </div>

        <!-- TABLE CARD -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Product List</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>

                        <tbody id="table"></tbody>

                        <tfoot>
                            <tr>
                                <td colspan="4"><b>Grand Total</b></td>
                                <td id="grand"></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script>
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const form = document.getElementById("form");
        const errorBox = document.getElementById("errorBox");

        // ===================== SUBMIT =====================
        form.onsubmit = async function(e) {
            e.preventDefault();

            form.classList.add("loading");
            errorBox.innerHTML = "";

            const nameInput = document.getElementById("name");
            const qtyInput = document.getElementById("qty");
            const priceInput = document.getElementById("price");
            const indexVal = document.getElementById("index").value;

            let formData = new FormData();
            formData.append("name", nameInput.value);
            formData.append("qty", qtyInput.value);
            formData.append("price", priceInput.value);
            formData.append("index", indexVal);

            let url = indexVal === "" ? "/products" : "/products/update";

            try {
                let res = await fetch(url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrf
                    },
                    body: formData
                });

                if (!res.ok) {
                    let err = await res.json();
                    errorBox.innerHTML = Object.values(err.errors).flat().join("<br>");
                    form.classList.remove("loading");
                    return;
                }

                form.reset();
                document.getElementById("index").value = "";
                load();

            } catch {
                errorBox.innerHTML = "Network error";
            }

            form.classList.remove("loading");
        };

        // ===================== LOAD =====================
        function load() {
            fetch('/products')
                .then(res => res.json())
                .then(data => {

                    let html = "";
                    let totalSum = 0;

                    if (data.length === 0) {
                        html = `<tr><td colspan="6" class="empty-state">No products added yet</td></tr>`;
                    }

                    data.forEach((p, i) => {
                        let total = p.qty * p.price;
                        totalSum += total;

                        html += `
            <tr>
                <td>${p.name}</td>
                <td>${p.qty}</td>
                <td>₹${p.price}</td>
                <td>${p.datetime}</td>
                <td><b>₹${total.toFixed(2)}</b></td>
                <td>
                    <div class="d-flex gap-2">
                        <button onclick="edit(${i})" class="btn btn-sm btn-outline-warning">Edit</button>
                        <button onclick="removeItem(${i})" class="btn btn-sm btn-outline-danger">Delete</button>
                    </div>
                </td>
            </tr>`;
                    });

                    document.getElementById("table").innerHTML = html;
                    document.getElementById("grand").innerText = "₹" + totalSum.toFixed(2);
                });
        }

        // ===================== EDIT =====================
        function edit(i) {
            fetch('/products')
                .then(res => res.json())
                .then(data => {
                    let p = data[i];

                    document.getElementById("name").value = p.name;
                    document.getElementById("qty").value = p.qty;
                    document.getElementById("price").value = p.price;
                    document.getElementById("index").value = i;

                    window.scrollTo({
                        top: 0,
                        behavior: "smooth"
                    });
                });
        }

        // ===================== DELETE =====================
        function removeItem(index) {
            if (!confirm("Delete this item?")) return;

            fetch(`/products/${index}`, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": csrf
                    }
                })
                .then(() => load())
                .catch(() => alert("Delete failed"));
        }

        load();
    </script>

</body>

</html>

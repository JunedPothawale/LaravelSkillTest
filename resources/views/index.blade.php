<!DOCTYPE html>
<html>

<head>
    <title>Laravel Product Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ✅ Use your Composer-copied Bootstrap -->
    <!--
        Github Repo to check time taken
        https://github.com/JunedPothawale/LaravelSkillTest -->
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</head>

<body class="bg-light">

    <!-- 🔷 NAVBAR -->
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Product Manager</span>
        </div>
    </nav>

    <div class="container">

        <!-- FORM CARD -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <h5 class="mb-3">Add / Update Product</h5>

                <form id="form" class="row g-3">
                    <input type="hidden" id="index">

                    <div class="col-md-4">
                        <label class="form-label">Product Name</label>
                        <input type="text" id="name" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" id="qty" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Price</label>
                        <input type="number" id="price" class="form-control" step="0.01">
                    </div>

                    <div class="col-md-2 d-grid">
                        <label class="form-label invisible">Submit</label>
                        <button class="btn btn-primary" id="submitBtn">
                            <span id="btnText">Save</span>
                            <span id="btnLoader" class="spinner-border spinner-border-sm d-none"></span>
                        </button>
                    </div>

                    <div class="col-12">
                        <div id="errorBox" class="text-danger small"></div>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABLE CARD -->
        <div class="card shadow-sm">
            <div class="card-body">

                <h5 class="mb-3">Product List</h5>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>

                        <tbody id="table"></tbody>

                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end fw-bold">Grand Total</td>
                                <td id="grand" class="fw-bold text-success"></td>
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
        const btnLoader = document.getElementById("btnLoader");
        const btnText = document.getElementById("btnText");

        // ===================== SUBMIT =====================
        form.onsubmit = async function(e) {
            e.preventDefault();

            errorBox.innerHTML = "";
            btnLoader.classList.remove("d-none");
            btnText.innerText = "Saving...";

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
                    return;
                }

                form.reset();
                document.getElementById("index").value = "";
                load();

            } catch {
                errorBox.innerHTML = "Network error";
            }

            btnLoader.classList.add("d-none");
            btnText.innerText = "Save";
        };

        // ===================== LOAD =====================
        function load() {
            fetch('/products')
                .then(res => res.json())
                .then(data => {

                    let html = "";
                    let totalSum = 0;

                    if (data.length === 0) {
                        html = `<tr><td colspan="6" class="text-center text-muted">No products found</td></tr>`;
                    }

                    data.forEach((p, i) => {
                        let total = p.qty * p.price;
                        totalSum += total;

                        html += `
            <tr>
                <td>${p.name}</td>
                <td><span class="badge bg-secondary">${p.qty}</span></td>
                <td>₹${p.price}</td>
                <td>${p.datetime}</td>
                <td class="fw-bold">₹${total.toFixed(2)}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button onclick="edit(${i})" class="btn btn-outline-warning">Edit</button>
                        <button onclick="removeItem(${i})" class="btn btn-outline-danger">Delete</button>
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
                .then(() => load());
        }

        load();
    </script>

</body>

</html>

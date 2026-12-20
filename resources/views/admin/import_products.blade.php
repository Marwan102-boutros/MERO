<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.css')
    @include('admin.header');
    <style>
        .import-card {
            background: #191c24;
            border-radius: 8px;
            padding: 30px;
            max-width: 850px;
            margin: 30px auto;
        }

        .import-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .import-subtitle {
            color: #9c9fa6;
            margin-bottom: 25px;
        }

        .import-help {
            background: #11141c;
            border: 1px solid #2c2e33;
            border-radius: 6px;
            padding: 18px;
            margin-top: 25px;
        }

        .import-help code {
            color: #00d25b;
        }

        .custom-file-input {
            background: #2a2d3a;
            color: #fff;
            border: 1px solid #3b3f4f;
            padding: 12px;
            border-radius: 5px;
            width: 100%;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="container-scroller">

        @include('admin.sidebar')

        <div class="container-fluid page-body-wrapper">



            <div class="main-panel">

                <div class="content-wrapper">

                    <div class="import-card">

                        <h2 class="import-title">Import Products</h2>

                        <p class="import-subtitle">
                            Upload an Excel or CSV file to create or update products in bulk.
                        </p>

                        @if(session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <form action="{{ url('/import_products_excel') }}"
                            method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            <div class="form-group">
                                <label for="products-file">
                                    Select Excel / CSV File
                                </label>

                                <input
                                    type="file"
                                    id="products-file"
                                    name="file"
                                    accept=".xlsx,.xls,.csv"
                                    class="custom-file-input"
                                    required>
                            </div>

                            <div class="action-buttons">

                                <button type="submit" class="btn btn-success">
                                    Import Products
                                </button>

                                <a href="{{ url('/download_products_template') }}"
                                    class="btn btn-info">
                                    Download Template
                                </a>

                                <a href="{{ url('/export_products_excel') }}"
                                    class="btn btn-primary">
                                    Export Products
                                </a>

                            </div>
                        </form>

                        <div class="import-help">

                            <h5>Required columns</h5>

                            <p class="mb-2">
                                The first row must contain these exact headings:
                            </p>

                            <code>
                                sku, title, description, image, category, quantity, price, discount
                            </code>

                            <hr>

                            <p class="mb-1">
                                Existing SKU:
                                <strong>updates the product</strong>
                            </p>

                            <p class="mb-1">
                                New SKU:
                                <strong>creates a new product</strong>
                            </p>

                            <p class="mb-0">
                                Image values currently refer to filenames stored inside
                                <code>public/product</code>.
                            </p>

                        </div>

                    </div>

                </div>



            </div>

        </div>

    </div>

    @include('admin.script')

</body>

</html>
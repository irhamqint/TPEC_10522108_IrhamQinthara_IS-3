<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<main style="margin-top: 70px">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <div class="card border border-dark border-1 shadow">
                    <div class="card-header bg-primary text-white">
                        <b>Data Produk</b>
                    </div>

                    <div class="card-body p-0">

                        {{-- KATEGORI --}}
                        <div class="row p-3 border-bottom">
                            <div class="col-4"><b>Kategori Produk </b></div>
                            <div class="col-1 text-center">:</div>
                            <div class="col-7">{{ $kategori_produk }}</div>
                        </div>

                        {{-- NAMA --}}
                        <div class="row p-3 border-bottom">
                            <div class="col-4"><b>Nama Produk </b></div>
                            <div class="col-1 text-center">:</div>
                            <div class="col-7">{{ $nama_produk }}</div>
                        </div>

                        {{-- STOK --}}
                        <div class="row p-3 border-bottom">
                            <div class="col-4"><b>Stok </b></div>
                            <div class="col-1 text-center">:</div>
                            <div class="col-7">{{ $stok }}</div>
                        </div>

                        {{-- HARGA --}}
                        <div class="row p-3 border-bottom">
                            <div class="col-4"><b>Harga Produk </b></div>
                            <div class="col-1 text-center">:</div>
                            <div class="col-7">Rp{{ number_format($harga_produk, 0, ',', '.') }}
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

</body>
</html>
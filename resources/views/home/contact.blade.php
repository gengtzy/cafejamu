<!DOCTYPE html>
<html lang="en">

<!-- Head Start -->
@include('home.head')
<!-- Head End -->

<body>


    <!-- Navbar Start -->
    @include('home.navbar')
    <!-- Navbar End -->

    <div class="container-xxl py-6">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <h1 class="display-5 mb-4" style="color: var(--secondary)">Jika Anda Ingin Melakukan Pemesanan,
                        Silakan
                        Order Di Bawah Ini</h1>
                    <hr>
                    <form action="{{ route('kirimWA') }}" method="">
                        @csrf
                        <div class="row g-3">
                            <h3 class="col-12 text-secondary">Data Diri :</h3>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="name" id="name"
                                        placeholder="Nama Kamu" required>
                                    <label for="name">Nama Kamu</label>
                                    @error('nama')
                                        <small>{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="numeric" class="form-control" name="phone" id="phone"
                                        placeholder="Nomer Telepon" required>
                                    <label for="phone">Nomor Telepon</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="address" id="address"
                                        placeholder="Alamat" required>
                                    <label for="address">Alamat</label>
                                </div>
                            </div>

                            <h3 class="col-12 text-secondary">Pesanan :</h3>
                            <div class="col-md-8">
                                <div class="form-floating">
                                    <select id="menuSelect" class="form-select" name="menu[]"
                                        aria-label="Default select example" multiple multiselect-search="true"
                                        multiselect-select-all="true" multiselect-max-items="10" required>
                                        @foreach ($menu as $menuItem)
                                            <option value="{{ $menuItem->nama }}">{{ $menuItem->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating" id="totalContainer" style="display: none;">
                                    <input type="numeric" class="form-control" id="total" readonly>
                                    <label for="total">Jumlah</label>
                                    <ul id="selectedOptionsList"
                                        style="list-style-type: none; padding-left: 0; margin-top: 10px;">
                                        <!-- Daftar opsi yang dipilih akan ditambahkan di sini -->
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-12"> <!-- Ubah class col-6 menjadi col-md-6 -->
                                <div class="form-floating">
                                    <input type="numeric" class="form-control" id="totalprice" placeholder="Total Harga"
                                        readonly>
                                    <label for="totalprice">Total Harga</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave a message here" id="message" style="height: 100px" name="message"
                                        required></textarea>
                                    <label for="message">Catatan</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary py-3 px-5" type="submit" id="submit">Kirim
                                    Pesanan</button>
                            </div>
                        </div>

                    </form>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <img class="img-fluid animated pulse infinite" src="home/img/orderan.png">
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    @include('home.footer')
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    {{-- <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script> --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="home/lib/wow/wow.min.js"></script>
    <script src="home/lib/easing/easing.min.js"></script>
    <script src="home/lib/waypoints/waypoints.min.js"></script>
    <script src="home/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="home/lib/counterup/counterup.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="home/js/multiselect-dropdown.js"></script>


    <!-- Template Javascript -->
    <script src="home/js/main.js"></script>

    @if ($message = Session::get('success'))
        <script>
            Swal.fire("{{ $message }}");
        </script>
    @endif


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuSelect = document.getElementById('menuSelect');
            const totalContainer = document.getElementById('totalContainer');
            const totalInput = document.getElementById('total');
            const selectedOptionsList = document.getElementById('selectedOptionsList');

            menuSelect.addEventListener('change', function() {
                const selectedOptions = this.selectedOptions;
                if (selectedOptions.length > 0) {
                    totalContainer.style.display =
                        'block'; // Tampilkan input jumlah jika ada opsi yang dipilih
                    selectedOptionsList.innerHTML = ''; // Kosongkan daftar opsi yang dipilih sebelumnya

                    // Tampilkan nama opsi, input jumlah, dan harga untuk setiap opsi yang dipilih
                    for (let i = 0; i < selectedOptions.length; i++) {
                        const optionName = selectedOptions[i].value;
                        const listItem = document.createElement('li');
                        listItem.textContent = optionName + ': ';

                        const quantityInput = document.createElement('input');
                        quantityInput.type = 'number';
                        quantityInput.min = '0';
                        quantityInput.value = '0';
                        quantityInput.classList.add('quantity');
                        quantityInput.dataset.menu =
                            optionName; // Menambahkan data-menu untuk menandai nama opsi

                        listItem.appendChild(quantityInput);
                        selectedOptionsList.appendChild(listItem);
                    }
                } else {
                    totalContainer.style.display =
                        'none'; // Sembunyikan input jumlah jika tidak ada opsi yang dipilih
                }
            });

            // Menambahkan event listener untuk mengupdate total ketika nilai input jumlah berubah
            totalInput.addEventListener('input', function() {
                updateTotal();
            });

            // Menambahkan event listener untuk mengupdate total ketika nilai input jumlah per opsi berubah
            selectedOptionsList.addEventListener('input', function(event) {
                if (event.target.classList.contains('quantity')) {
                    updateTotal();
                }
            });

            // Fungsi untuk mengupdate total berdasarkan nilai input jumlah
            function updateTotal() {
                let total = 0;
                const quantityInputs = document.querySelectorAll('.quantity');
                quantityInputs.forEach(function(input) {
                    const menuItem = input.dataset.menu;
                    const quantity = parseInt(input.value);
                    total += quantity; // Menambahkan jumlah dari setiap opsi
                });
                totalInput.value = total; // Mengupdate nilai input jumlah
            }
        });

        document.getElementById("submit").addEventListener("click", function(event) {
            event.preventDefault();

            var name = document.getElementById('name').value;
            var address = document.getElementById('address').value;
            var phone = document.getElementById('phone').value;
            var message = document.getElementById('message').value;
            var totalPrice = document.getElementById('totalprice').value;

            // if (name.trim() === '' || address.trim() === '' || phone.trim() === '' || menuSelect.trim() === '' ||
            //     message.trim() === '') {
            //     alert('Mohon lengkapi semua field yang diperlukan.');
            //     return; // Menghentikan eksekusi skrip jika ada field yang kosong
            // }

            var selectedOptions = [];
            var optionsList = document.getElementById('selectedOptionsList').getElementsByTagName('li');
            var totalQuantity = 0; // Jumlah total pesanan dari semua opsi
            for (var i = 0; i < optionsList.length; i++) {
                var menuItem = optionsList[i].getElementsByTagName('input')[0].dataset.menu;
                var quantity = parseInt(optionsList[i].getElementsByTagName('input')[0].value);
                selectedOptions.push(menuItem + ": " +
                    quantity); // Menambahkan nama opsi dan jumlah ke array selectedOptions
                totalQuantity += quantity; // Menambahkan jumlah pesanan untuk opsi saat ini ke totalQuantity
            }

            var whatsappMessage = encodeURIComponent(
                "Permisi Bapak/Ibu Admin Cafe Love Jamu, saya,\n" +
                "Nama: " + name + "\n" +
                "Alamat: " + address + "\n" +
                "Nomor Telepon: " + phone + "\n\n" +
                "Ingin Memesan,\n" +
                "Pesanan: " + selectedOptions.join(", ") + "\n" +
                "Jumlah Pesanan: " + totalQuantity + "\n" +
                "Total Bayar: Rp." + totalPrice + "\n\n" +
                "Catatan: " + message
            );
            var whatsappLink = "https://api.whatsapp.com/send?phone=6282244958864&text=" +
                whatsappMessage;


            // Membuka link WhatsApp di tab atau jendela baru
            window.open(whatsappLink, '_blank');

            // Mereset formulir
            document.getElementById('name').value = '';
            document.getElementById('address').value = '';
            document.getElementById('phone').value = '';
            document.getElementById('message').value = '';
            document.getElementById('totalprice').value = '';

            // Mereset jumlah pesanan pada opsi yang dipilih
            var optionsList = document.getElementById('selectedOptionsList').getElementsByTagName('li');
            for (var i = 0; i < optionsList.length; i++) {
                optionsList[i].getElementsByTagName('input')[0].value = '';
            }

            // Untuk navigasi halaman setelah mengirim pesan
            // window.location.href = "/halaman-terima-pesan";
        });
    </script>

    <script>
        // Fungsi untuk mengambil harga dari database berdasarkan nama opsi
        function getPriceFromDatabase(optionName) {
            return fetch('/getPrice?name=' + optionName)
                .then(response => response.json())
                .then(data => {
                    return parseFloat(data.price); // Mengembalikan harga sebagai float
                })
                .catch(error => {
                    console.error('Error:', error);
                    return 0; // Mengembalikan 0 jika terjadi kesalahan
                });
        }

        // Fungsi untuk mengupdate total harga berdasarkan nilai input jumlah
        function updateTotal() {
            let total = 0;
            const quantityInputs = document.querySelectorAll('.quantity');
            quantityInputs.forEach(function(input) {
                const price = parseFloat(input.dataset.price);
                const quantity = parseInt(input.value);
                if (!isNaN(price) && !isNaN(quantity)) {
                    total += price * quantity; // Menambahkan harga dari setiap opsi yang dipilih
                }
            });
            const totalInput = document.getElementById('totalprice');
            if (totalInput) {
                totalInput.value = total.toFixed(2); // Mengupdate nilai input total harga
            }
        }

        // Ketika dokumen telah dimuat sepenuhnya
        document.addEventListener('DOMContentLoaded', function() {
            const menuSelect = document.getElementById('menuSelect');
            const totalContainer = document.getElementById('totalContainer');
            const selectedOptionsList = document.getElementById('selectedOptionsList');

            // Ketika pilihan menu berubah
            menuSelect.addEventListener('change', function() {
                const selectedOptions = this.selectedOptions;
                if (selectedOptions.length > 0) {
                    totalContainer.style.display =
                        'block'; // Tampilkan input jumlah jika ada opsi yang dipilih
                    selectedOptionsList.innerHTML = ''; // Kosongkan daftar opsi yang dipilih sebelumnya

                    // Tampilkan nama opsi, input jumlah, dan harga untuk setiap opsi yang dipilih
                    for (let i = 0; i < selectedOptions.length; i++) {
                        const optionName = selectedOptions[i].value;
                        getPriceFromDatabase(optionName).then(price => {
                            const listItem = document.createElement('li');
                            listItem.textContent = optionName + ': ';

                            const quantityInput = document.createElement('input');
                            quantityInput.type = 'number';
                            quantityInput.min = '0';
                            quantityInput.value = '0';
                            quantityInput.classList.add('quantity');
                            quantityInput.dataset.menu = optionName;
                            quantityInput.dataset.price =
                                price; // Set data-price dengan harga dari database

                            listItem.appendChild(quantityInput);
                            selectedOptionsList.appendChild(listItem);
                        });
                    }
                } else {
                    totalContainer.style.display =
                        'none'; // Sembunyikan input jumlah jika tidak ada opsi yang dipilih
                }
            });

            // Menambahkan event listener untuk mengupdate total ketika nilai input jumlah berubah
            selectedOptionsList.addEventListener('input', function(event) {
                if (event.target.classList.contains('quantity')) {
                    updateTotal();
                }
            });

            // Menjalankan fungsi updateTotal saat halaman dimuat
            updateTotal();
        });
    </script>

    <script>
        $(document).ready(function() {
            // Untuk toggle navbar
            $(".navbar-toggler").click(function() {
                $(".collapse").toggleClass("show");
            });

            // Untuk dropdown
            $(".nav-item.dropdown").hover(function() {
                $(this).find('.dropdown-menu').first().stop(true, true).slideDown(150);
            }, function() {
                $(this).find('.dropdown-menu').first().stop(true, true).slideUp(105);
            });
        });
    </script>

</body>

</html>

{{-- <div class="position-relative rounded overflow-hidden h-100">
    <iframe class="position-relative w-100 h-100"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd"
        frameborder="0" style="min-height: 450px; border:0;" allowfullscreen="" aria-hidden="false"
        tabindex="0"></iframe>
</div> --}}

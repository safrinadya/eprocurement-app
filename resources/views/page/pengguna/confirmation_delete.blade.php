<!-- Modal Delete -->
<div class="modal fade"
    id="confirmationDelete-{{ $user->id }}"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <form action="/pengguna/{{ $user->id }}" method="POST">

            @csrf
            @method('DELETE')

            <div class="modal-content border-0" style="border-radius:20px;">

                {{-- Header --}}
                <div class="modal-header border-0 px-5 pt-4">

                    <h2 class="font-weight-bold mb-0"
                        style="
                            font-size:24px;
                            color:#111;
                        ">
                        Konfirmasi Hapus
                    </h2>

                    <button
                        type="button"
                        class="btn-close"
                        data-dismiss="modal"
                        aria-label="Close"
                        style="
                            font-size:14px;
                            background:none;
                            border:none;
                            opacity:0.6;
                        ">
                        &times;
                    </button>

                </div>

                {{-- Body --}}
                <div class="modal-body text-center py-2 px-5">

                    {{-- Icon --}}
                    <div class="mb-4">

                        <div
                            style="
                                width:80px;
                                height:80px;
                                margin:auto;
                                border:6px solid #000;
                                border-radius:50%;
                                position:relative;
                            ">

                            <div
                                style="
                                    width:6px;
                                    height:70px;
                                    background:#000;
                                    position:absolute;
                                    transform:rotate(45deg);
                                    top:0;
                                    bottom:0;
                                    left:0;
                                    right:0;
                                    margin:auto;
                                ">
                            </div>

                        </div>

                    </div>

                    {{-- Judul --}}
                    <h2
                        style="
                            font-size:28px;
                            font-weight:700;
                            color:#111;
                        ">
                        Hapus Data Pengguna?
                    </h2>

                    {{-- Keterangan --}}
                    <p
                        style="
                            font-size:16px;
                            color:#6c6c6c;
                            margin-top:12px;
                            margin-bottom:40px;
                        ">

                        Data pengguna
                        <strong>{{ $user->nama }}</strong>
                        akan dihapus secara permanen.

                    </p>

                    {{-- Button --}}
                    <div class="d-flex justify-content-center">

                        <button
                            type="button"
                            class="btn mr-4"
                            data-dismiss="modal"
                            style="
                                width:130px;
                                height:48px;
                                border:2px solid #222;
                                border-radius:10px;
                                background:#fff;
                                font-size:16px;
                            ">

                            Batal

                        </button>

                        <button
                            type="submit"
                            class="btn btn-danger"
                            style="
                                width:160px;
                                height:48px;
                                border-radius:10px;
                                font-size:16px;
                                background:#FF3131;
                                border:none;
                            ">

                            <i class="fas fa-trash mr-2"></i>
                            Ya, Hapus

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>
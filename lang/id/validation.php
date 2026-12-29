<?php

return [
    'required' => ':Attribute wajib diisi.',
    'required_without' => 'Sertakan ciri khusus atau foto bukti.',
    'string' => ':Attribute harus berupa teks.',
    'email' => 'Alamat email tidak valid.',
    'unique' => ':Attribute sudah digunakan.',
    'alpha_num' => ':Attribute hanya boleh berisi huruf dan angka.',
    'image' => ':Attribute harus berupa gambar.',
    'mimes' => 'Format :attribute harus JPG, PNG, atau WebP.',
    'uploaded' => 'Berkas gagal diunggah. Periksa batas ukuran unggahan PHP.',
    'before_or_equal' => ':Attribute tidak boleh melebihi hari ini.',
    'date' => ':Attribute tidak valid.', 'date_format' => 'Format :attribute tidak valid.',
    'exists' => 'Pilihan :attribute tidak tersedia.', 'in' => 'Pilihan :attribute tidak valid.',
    'confirmed' => 'Konfirmasi kata sandi tidak cocok.',
    'regex' => 'Gunakan nomor HP yang dimulai dengan 0, 62, atau +62 tanpa spasi.',
    'min' => ['string' => ':Attribute minimal :min karakter.'],
    'max' => ['string' => ':Attribute maksimal :max karakter.', 'file' => 'Ukuran :attribute maksimal 2 MB.'],
    'attributes' => ['item_name' => 'nama barang', 'name' => 'nama', 'password' => 'kata sandi', 'description' => 'deskripsi', 'category_id' => 'kategori', 'nim' => 'NIM', 'photo' => 'foto', 'proof_photo' => 'foto bukti', 'lost_date' => 'tanggal hilang', 'found_date' => 'tanggal ditemukan', 'event_time' => 'waktu', 'found_location' => 'lokasi penemuan', 'last_seen_location' => 'lokasi terakhir', 'storage_location' => 'lokasi penyimpanan', 'proof_description' => 'ciri khusus', 'admin_note' => 'catatan admin', 'no_hp' => 'nomor HP'],
];

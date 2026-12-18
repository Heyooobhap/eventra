<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\PembayaranBerhasil;
use Illuminate\Support\Facades\Storage;

//====== BAGIAN KONEKSI YA ========

Route::get('/', function () {

    if (session('admin_id')) {
        return redirect('/admin/dashboard');
    }

    $rekomendasi = DB::table('daftar_event')
    ->orderBy('id_event', 'desc')
    ->where('is_rekomendasi',1)
    ->where('status', 'aktif')
    ->limit(3)
    ->get();

    $kategori = DB::table('daftar_event')
    ->select('jenis_event')
    ->where('status', 'aktif')
    ->distinct()
    ->get();

    $tingkat= DB::table('daftar_event')
    ->select('tingkat')
    ->where('status', 'aktif')
    ->distinct()
    ->get();

    $berita = DB::table('berita')
    ->where('status_berita', 'publikasi')
    ->orderBy('tanggal_publikasi', 'desc')
    ->limit(3)
    ->get();

    $eventSedangTren = DB::table('daftar_event')
        ->orderBy('id_event', 'desc')
        ->where('status', 'aktif')
        ->limit(8)
        ->get();

    $eventInternasional = DB::table('daftar_event')
        ->where('tingkat', 'Internasional')
        ->where('status', 'aktif')
        ->latest('id_event')
        ->limit(8)
        ->get();

    $eventNasional = DB::table('daftar_event')
        ->where('tingkat', 'Nasional')
        ->where('status', 'aktif')
        ->latest('id_event')
        ->limit(8)
        ->get();

    $eventDaerah = DB::table('daftar_event')
        ->where('tingkat', 'Daerah')
        ->where('status', 'aktif')
        ->latest('id_event')
        ->limit(8)
        ->get();

    $eventKampus = DB::table('daftar_event')
        ->where('tingkat', 'Kampus')
        ->where('status', 'aktif')
        ->latest('id_event')
        ->limit(8)
        ->get();

    $dataEvent = compact(
        'rekomendasi',
        'kategori',
        'tingkat',
        'eventSedangTren',
        'eventInternasional',
        'eventNasional',
        'eventDaerah',
        'eventKampus',
        'berita'
    );

    if (session('admin_id')) {

        $admin = DB::table('akun_admin')
        ->where('id_admin', session('admin_id'))
        ->first();

        return view('tampilan/dashboard', array_merge($dataEvent,compact('admin')));

    } elseif (session('user_id')) {

        $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

        return view('tampilan/dashboard', array_merge($dataEvent,compact('user')));

    } else {

        return view('tampilan/dashboard', $dataEvent);
    }
    });

Route::get('/register', function () {
    return view('koneksi/register');
    });

Route::post('/register', function (Request $request) {

    $request->validate([
    'nama' => 'required',
    'email' => 'required|email|unique:akun_user,email',
    'password' => 'required'

    ], [
    'email.unique' => 'Email sudah terdaftar!',
    'email.required' => 'Email wajib diisi!',
    'email.email' => 'Format email tidak valid!',
    'nama.required' => 'Nama wajib diisi!',
    'password.required' => 'Password wajib diisi!'
    ]);

    DB::table('akun_user')->insert([
        'nama' => $request->nama,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'jenis_kelamin' => null,
        'no_telepon' => null,
        'tanggal_lahir' => null,
    ]);
    return redirect('/register')->with('registrasi_success', 'Register berhasil dibuat');
    });;

Route::get('/register_berhasil', function () {
    return view('koneksi/register_berhasil');
    });

//======= BAGIAN LOGIN =======

Route::get('/login', function () {

    $admin = DB::table('akun_admin')->first();

    if ($admin == null) {

        $id = DB::table('akun_admin')->insertGetId([
            'nama' => 'admin',
            'email' => 'admin123@admin.com',
            'password' => '123'
        ], 'id_admin');

        return redirect('login');
    }  else {
        return view('koneksi/login');
    }

    });

Route::post('/login', function (Request $request) { 

    $request->validate([
    'email' => 'required|email',
    'password' => 'required'
    ], [
    'email.required' => 'Email wajib diisi!',
    'email.email' => 'Format email tidak valid!',
    'password.required' => 'Password wajib diisi!'
    ]);

    $admin=DB::table('akun_admin')
    ->where('email',$request->email)
    ->first();

    $user=DB::table('akun_user')
    ->where('email',$request->email)
    ->whereNull('deleted_at')
    ->first();

    if ($admin && ($request->password == $admin->password)) {
        session()->forget('user_id');
        $request->session()->regenerate();
        session(['admin_id' => $admin->id_admin]);
        return redirect('/admin/dashboard');
    } elseif ($user && Hash::check($request->password, $user->password)) {
        session()->forget('admin_id');
        $request->session()->regenerate();
        session(['user_id' => $user->id_user]);
        return redirect('dashboard');
        
    } else {
        return back()->withErrors(['login gagal!']);
    }  
    });

Route::get('/admin/dashboard', function () {

    abort_unless(session('admin_id'), 403);

    $jumlah_event = DB::table('daftar_event')->count();

    $jrekomendasi = DB::table('daftar_event')
    ->where('is_rekomendasi',1)
    ->count();

    $jberita = DB::table('berita')->count();

    $data= compact(
        'jumlah_event',
        'jrekomendasi',
        'jberita'
    );

    return view('admin.dashboard', $data);
    });

Route::get('/admin/rekomendasi', function (Request $request) {

    abort_unless(session('admin_id'), 403);

    $event = DB::table('daftar_event')
    ->where('status','aktif');

    if ($request->filter == 'rekomendasi') {
    $event->where('is_rekomendasi', 1);
    }

    if ($request->search) {
        $event->where('nama_event', 'like', '%' . $request->search . '%');
    }

    $event = $event->get();

    $jumlah_event = DB::table('daftar_event')
    ->where('status','aktif')
    ->count();

    $jrekomendasi = DB::table('daftar_event')
    ->where('is_rekomendasi', 1)
    ->count();

    $data= compact(
        'jumlah_event',
        'jrekomendasi',
        'event'
    );
    return view('admin.rekomendasi', $data);
    });

Route::post('/admin/rekomendasi/tambah/{id}', function ($id) {

    abort_unless(session('admin_id'), 403);

    $jumlah = DB::table('daftar_event')
        ->where('is_rekomendasi', 1)
        ->count();

    if ($jumlah >= 3) {
        return back()->with('error', 'Maksimal hanya 3 rekomendasi!');
    }

    DB::table('daftar_event')
        ->where('id_event', $id)
        ->where('status', 'aktif')
        ->update(['is_rekomendasi' => 1]);

    return back()->with('success', 'Event berhasil ditambahkan ke rekomendasi!');
    });

Route::post('/admin/rekomendasi/hapus/{id}', function ($id) {

    abort_unless(session('admin_id'), 403);

    DB::table('daftar_event')
        ->where('id_event', $id)
        ->update(['is_rekomendasi' => 0]);

    return back()->with('success', 'Rekomendasi berhasil dihapus!');
    });

Route::post('/admin/event/setuju/{id}', function ($id) {

    abort_unless(session('admin_id'), 403);

    DB::table('daftar_event')
        ->where('id_event', $id)
        ->where('status', 'pending')
        ->update([
            'status' => 'aktif'
        ]);

    return redirect('/admin/control-event');
    });


// Menolak event
Route::post('/admin/event/tolak/{id}', function ($id) {

    abort_unless(session('admin_id'), 403);

    DB::table('daftar_event')
        ->where('id_event', $id)
        ->where('status', 'pending')
        ->update([
            'status' => 'gagal'
        ]);

    return redirect('/admin/control-event');
    });
Route::get('/admin/control-event', function (Request $request) {

    abort_unless(session('admin_id'), 403);

    $event = DB::table('daftar_event');

    // Filter pencarian nama event
    if ($request->search) {
        $event->where('nama_event', 'like', '%' . $request->search . '%');
    }

    // Filter kategori
    if ($request->kategori && $request->kategori != 'semua') {
        $event->where('jenis_event', $request->kategori);
    }

    // Filter status
    if ($request->status == 'menunggu') {
        $event->where('status', 'pending');
    } elseif ($request->status == 'disetujui') {
        $event->where('status', 'aktif');
    } elseif ($request->status == 'ditolak') {
        $event->where('status', 'gagal');
    } elseif ($request->status == 'nonaktif') {
        $event->where('status', 'expired');
    }

    $event = $event->orderBy('created_at', 'desc')->get();

    $jevent = DB::table('daftar_event')->count();

    $jpending = DB::table('daftar_event')
    ->where('status', 'pending')
    ->count();

    $jaktif = DB::table('daftar_event')
    ->where('status', 'aktif')
    ->count();

    $jnon = DB::table('daftar_event')
    ->whereIn('status', ['gagal', 'expired'])
    ->count();

    $data= compact(
        'event',
        'jevent',
        'jpending',
        'jaktif',
        'jnon'
    );

    return view('admin.control_event', $data);
    });

//======= BAGIAN LOGOUT =======

Route::get('/logout', function () {

    if (!session('user_id') && !session('admin_id')) {
        abort(403);
    }

    return view('koneksi/logout');
    });

Route::post('/logout', function (Request $request) {

    if (!session('user_id') && !session('admin_id')) {
        abort(403);
    }

    session()->invalidate();
    session()->regenerateToken();
    
    return redirect('login');
    });

//======= BAGIAN DASHBOARD =======

Route::get('/dashboard', function () {

    if (session('admin_id')) {
        return redirect('/admin/dashboard');
    }

    $rekomendasi = DB::table('daftar_event')
    ->orderBy('id_event', 'desc')
    ->where('is_rekomendasi',1)
    ->where('status', 'aktif')
    ->limit(3)
    ->get();

    $berita = DB::table('berita')
    ->where('status_berita', 'publikasi')
    ->orderBy('tanggal_publikasi', 'desc')
    ->limit(3)
    ->get();

    $kategori = DB::table('daftar_event')
    ->select('jenis_event')
    ->where('status', 'aktif')
    ->distinct()
    ->get();

    $tingkat= DB::table('daftar_event')
    ->select('tingkat')
    ->where('status', 'aktif')
    ->distinct()
    ->get();

    $eventSedangTren = DB::table('daftar_event')
        ->orderBy('id_event', 'desc')
        ->where('status', 'aktif')
        ->limit(8)
        ->get();

    $eventInternasional = DB::table('daftar_event')
        ->where('tingkat', 'Internasional')
        ->latest('id_event')
        ->where('status', 'aktif')
        ->limit(8)
        ->get();

    $eventNasional = DB::table('daftar_event')
        ->where('tingkat', 'Nasional')
        ->latest('id_event')
        ->where('status', 'aktif')
        ->limit(8)
        ->get();

    $eventDaerah = DB::table('daftar_event')
        ->where('tingkat', 'Daerah')
        ->latest('id_event')
        ->where('status', 'aktif')
        ->limit(8)
        ->get();

    $eventKampus = DB::table('daftar_event')
        ->where('tingkat', 'Kampus')
        ->latest('id_event')
        ->where('status', 'aktif')
        ->limit(8)
        ->get();

    $dataEvent = compact(
        'rekomendasi',
        'kategori',
        'tingkat',
        'eventSedangTren',
        'eventInternasional',
        'eventNasional',
        'eventDaerah',
        'eventKampus',
        'berita'
    );

    if (session('admin_id')) {

        $admin = DB::table('akun_admin')
        ->where('id_admin', session('admin_id'))
        ->first();

        return view('tampilan/dashboard', array_merge($dataEvent,compact('admin')));

    } elseif (session('user_id')) {

        $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

        return view('tampilan/dashboard', array_merge($dataEvent,compact('user')));

    } else {

        return view('tampilan/dashboard', $dataEvent);
    }

    });

Route::get('/profile', function () {
    if (session('admin_id')) {

        $admin = DB::table('akun_admin')
        ->where('id_admin', session('admin_id'))
        ->first();

        return view('/dashboard/profile', compact('admin'));

    } elseif (session('user_id')) {

        $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

        return view('/dashboard/profile', compact('user'));

    }else {
        return redirect('/login');
    }
    });

Route::get('/edit_profile', function () {
    if (session('admin_id')) {

        $admin = DB::table('akun_admin')
        ->where('id_admin', session('admin_id'))
        ->first();

        return view('/dashboard/edit', compact('admin'));

    } elseif (session('user_id')) {

        abort_unless(session('user_id'), 403);

        $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

        return view('/dashboard/edit', compact('user'));

    }else {
        return redirect('/login');
    }
    });

Route::get('/edit_berhasil', function () {

    abort_unless(session('user_id'), 403);

    if (session('admin_id')) {

        $admin = DB::table('akun_admin')
        ->where('id_admin', session('admin_id'))
        ->first();

        return view('/dashboard/edit_berhasil', compact('admin'));

    } elseif (session('user_id')) {

        $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

        return view('/dashboard/edit_berhasil', compact('user'));

    }else {
        return redirect('/login');
    }
    });

Route::post('/edit_profile', function (Request $request) {

    abort_unless(session('user_id'), 403);

    $request->validate([
    'nama' => 'required',
    'email' => [
    'required',
    'email',
    Rule::unique('akun_user', 'email')->ignore(session('user_id'), 'id_user')
    ],
    'tanggal_lahir' => 'required',
    'no_telepon' => 'required',
    'jenis_kelamin' => 'required'
    ], [
    'email.required' => 'Email wajib diisi!',
    'email.email' => 'Format email tidak valid!',
    'nama.required' => 'Username wajib diisi!',
    'jenis_kelamin.required' => 'jenis kelamin wajib diisi!',
    'no_telepon.required' => 'no telepon wajib diisi!',
    'tanggal_lahir.required' => 'tanggal_lahir wajib diisi!'

    ]);

    DB::table('akun_user')
    ->where('id_user', session('user_id'))
    ->update([
        'nama' => $request->nama,
        'email' => $request->email,
        'jenis_kelamin' => $request->jenis_kelamin,
        'no_telepon' => $request->no_telepon,
        'tanggal_lahir' => $request->tanggal_lahir
    ]);

    return redirect('/profile')->with('profile_success', 'Profil berhasil diperbarui.');
    });;

Route::post('/delete_profile', function (Request $request) {

    abort_unless(session('user_id'), 403);
    
    $userId = session('user_id');
    if (!$userId) {
        return redirect('login');
    }

    $accountDeleted = DB::transaction(function () use ($userId) {
        $events = DB::table('daftar_event')
            ->where('id_user', $userId)
            ->lockForUpdate()
            ->get(['id_event', 'status']);

        if ($events->contains('status', 'aktif')) {
            return false;
        }

        $eventIds = $events->pluck('id_event');

        $participantQuery = DB::table('peserta')->where('id_user', $userId);
        $ticketQuery = DB::table('tiket')->where('id_user', $userId);

        if ($eventIds->isNotEmpty()) {
            $participantQuery->orWhereIn('id_event', $eventIds);
            $ticketQuery->orWhereIn('id_event', $eventIds);
        }

        $participantIds = $participantQuery->pluck('id_peserta');
        $ticketIds = $ticketQuery->pluck('id_tiket');

        $paymentQuery = DB::table('pembayaran')->where('id_user', $userId);
        if ($participantIds->isNotEmpty()) {
            $paymentQuery->orWhereIn('id_peserta', $participantIds);
        }
        if ($ticketIds->isNotEmpty()) {
            $paymentQuery->orWhereIn('id_tiket', $ticketIds);
        }
        $paymentQuery->delete();

        $participantDeleteQuery = DB::table('peserta')->where('id_user', $userId);
        $ticketDeleteQuery = DB::table('tiket')->where('id_user', $userId);
        if ($eventIds->isNotEmpty()) {
            $participantDeleteQuery->orWhereIn('id_event', $eventIds);
            $ticketDeleteQuery->orWhereIn('id_event', $eventIds);
            DB::table('rekomendasi')->whereIn('id_event', $eventIds)->delete();
        }
        $participantDeleteQuery->delete();
        $ticketDeleteQuery->delete();

        if ($eventIds->isNotEmpty()) {
            DB::table('daftar_event')->whereIn('id_event', $eventIds)->delete();
        }

        DB::table('akun_user')->where('id_user', $userId)->delete();

        return true;
    });

    if (!$accountDeleted) {
        return redirect('/profile')->with(
            'delete_account_error',
            'Akun tidak bisa dihapus karena masih memiliki event aktif. Nonaktifkan atau selesaikan event tersebut terlebih dahulu.'
        );
    }

    session()->flush();
    return redirect('login');
    });

//======= BAGIAN EVENT =======

Route::get('/events', function (Request $request) {

    if (session('admin_id')) {
        return redirect('/admin/control-event');
    }

    $query = DB::table('daftar_event')
        ->where('status', 'aktif');

    if ($request->kategori) {
        $query->where('jenis_event', $request->kategori);
    }

    if ($request->tingkat) {
        $query->where('tingkat', $request->tingkat);
    }

    if ($request->search) {
        $query->where('nama_event', 'like', '%' . $request->search . '%');
    }

    $event = $query->get();

    $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

    $kategori = DB::table('daftar_event')
    ->select('jenis_event')
    ->where('status', 'aktif')
    ->distinct()
    ->get();

    $tingkat = DB::table('daftar_event')
    ->select('tingkat')
    ->where('status', 'aktif')
    ->distinct()
    ->get();

    return view('tampilan/events', compact('user','event','kategori','tingkat'));

    });

Route::get('/event/{id}', function (Request $request, $id) {

    if(!session('user_id')){
        return redirect('login');
    }

    if($request->kategori){
    $event=DB::table('daftar_event')
    ->where('jenis_event', $request->kategori)
    ->where('id_user', session('user_id'))
    ->get();

    }else if($request->tingkat){
    $event=DB::table('daftar_event')
    ->where('tingkat', $request->tingkat)
    ->where('id_user', session('user_id'))
    ->get();

    }else {
    $event = DB::table('daftar_event')
    ->where('id_user', session('user_id'))         
    ->get();
    }

    $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

    $kategori = DB::table('daftar_event')
    ->select('jenis_event')
    ->distinct()
    ->get();

    $tingkat = DB::table('daftar_event')
    ->select('tingkat')
    ->where('id_user', session('user_id'))
    ->distinct()
    ->get();

    return view('tampilan/event_saya', compact('user','event','kategori','tingkat'));

    });

Route::get('/create', function () {

    abort_unless(session('user_id'), 403);

    return view('event/create');
    });  

Route::post('/create', function (Request $request) {

    abort_unless(session('user_id'), 403);

    $request->validate([
    'nama_event' => 'required',
    'gambar' => 'required|image',
    'jenis_event' => 'required',
    'tingkat' => 'required',
    'harga' => 'required|numeric',
    'htm' => 'required|numeric',
    'kuota' => 'required|numeric',
    'syarat_ketentuan' => 'required',
    'lokasi' => 'required',
    'detail_deskripsi' =>'required',
    'tanggal_event' =>'required'

    ], [
    'nama_event.required' => 'Nama event wajib diisi!',
    'gambar.required' => 'Gambar wajib diupload!',
    'jenis_event.required' => 'Jenis event wajib diisi!',
    'tingkat.required' => 'Tingkat wajib diisi!',
    'harga.required' => 'Harga wajib diisi!',
    'harga.numeric' => 'Harga harus berupa angka!',
    'htm.required' => 'Htm wajib diisi!',
    'htm.numeric' => 'Htm harus berupa angka!',
    'kuota.required' => 'kuota wajib diisi!',
    'kuota.numeric' => 'kuota harus berupa angka!',
    'lokasi.required' => 'lokasi wajib diisi!',
    'syarat_ketentuan.required' => 'syarat ketentuan wajib diisi!',
    'detail_deskripsi.required' => 'Tambahkan deskripsi!',
    'tanggal_event.required' => 'Tanggal event wajib diisi!'

    ]);

    $gambar = $request->file('gambar')->store('events', 'public');

    DB::table('daftar_event')->insert([
        'id_user' => session('user_id'),
        'nama_event' => $request->nama_event,
        'gambar' => $gambar,
        'jenis_event' => $request->jenis_event,
        'tingkat' => $request->tingkat,
        'status' => 'pending',
        'harga' => $request->harga,
        'htm' => $request->htm,
        'kuota' => $request->kuota,
        'lokasi' => $request->lokasi,
        'syarat_ketentuan' => $request->syarat_ketentuan,
        'deskripsi' => Str::limit($request->detail_deskripsi, 100),
        'detail_deskripsi' => $request->detail_deskripsi,
        'tanggal_event' => $request->tanggal_event 

    ]);

    return redirect('/event/' . session('user_id'))->with('event_success', 'Event berhasil ditambahkan');

    });

Route::get('/create_berhasil', function () {
    abort_unless(session('user_id'), 403);

    return view('event/create_berhasil');
    });

Route::post('/edit_event/{id}', function (Request $request,$id) {

        abort_unless(session('user_id'), 403);

    $request->validate([
    'nama_event' => 'required',
    'gambar' => 'nullable|image',
    'jenis_event' => 'required',
    'tingkat' => 'required',
    'harga' => 'required|numeric',
    'htm' => 'required|numeric',
    'kuota' => 'required|numeric',
    'syarat_ketentuan' => 'required',
    'lokasi' => 'required',
    'detail_deskripsi' =>'required',
    'tanggal_event' =>'required'

    ], [
    'nama_event.required' => 'Nama event wajib diisi!',
    'jenis_event.required' => 'Jenis event wajib diisi!',
    'tingkat.required' => 'Tingkat wajib diisi!',
    'harga.required' => 'Harga wajib diisi!',
    'harga.numeric' => 'Harga harus berupa angka!',
    'htm.required' => 'Htm wajib diisi!',
    'htm.numeric' => 'Htm harus berupa angka!',
    'kuota.required' => 'kuota wajib diisi!',
    'kuota.numeric' => 'kuota harus berupa angka!',
    'lokasi.required' => 'lokasi wajib diisi!',
    'syarat_ketentuan.required' => 'syarat ketentuan wajib diisi!',
    'detail_deskripsi.required' => 'Tambahkan deskripsi!',
    'tanggal_event.required' => 'Tanggal event wajib diisi!'

    ]);

    $event = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    abort_if(!$event, 404);

    abort_unless(
        (int) $event->id_user === (int) session('user_id'),
        403
    );

    if ($request->hasFile('gambar')) {
    $gambar = $request->file('gambar')->store('events', 'public');
    } else {
    $gambar = $event->gambar;
    }

    DB::table('daftar_event')
    ->where('id_event', $id)
    ->update([
        'nama_event' => $request->nama_event,
        'gambar' => $gambar,
        'jenis_event' => $request->jenis_event,
        'tingkat' => $request->tingkat,
        'harga' => $request->harga,
        'status' => 'pending',
        'htm' => $request->htm,
        'kuota' => $request->kuota,
        'lokasi' => $request->lokasi,
        'syarat_ketentuan' => $request->syarat_ketentuan,
        'deskripsi' => Str::limit($request->detail_deskripsi, 100),
        'detail_deskripsi' => $request->detail_deskripsi,
        'tanggal_event' => $request->tanggal_event 
    ]);

    return redirect('edit_event_berhasil/'. $id);
    });

Route::get('/edit_event/{id}', function ($id) {

        abort_unless(session('user_id'), 403);

     $event = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    if (!$event) {
        return back()->withErrors(['Event tidak ditemukan!']);
    }

    if(session('user_id') == $event->id_user){

    return view('event/edit',compact('event'));
    }else {
        return back()->withErrors(['Edit Gagal!']);
    }
    });

Route::get('/edit_event_berhasil/{id}', function ($id) {

        abort_unless(session('user_id'), 403);

     $event = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    abort_if(!$event, 404);

    abort_unless(
        (int) $event->id_user === (int) session('user_id'),
        403
    );

    return view('event/edit_event_berhasil',compact('event'));
    });

Route::post('/delete_event/{id}', function (Request $request,$id) {

        abort_unless(session('user_id'), 403);

    if (!session('user_id')) {
        return redirect('login');
    }

    $event = DB::table('daftar_event')
        ->where('id_event', $id)
        ->first();

    if (!$event) {
        return back()->withErrors(['Event tidak ditemukan!']);
    }

    if ((int) session('user_id') !== (int) $event->id_user) {
        abort(403);
    }

    if ($event->status === 'aktif') {
        $deleteBlockMessage = 'Event yang masih aktif tidak bisa dihapus.';
    } elseif (
        DB::table('peserta')->where('id_event', $id)->exists()
        || DB::table('tiket')->where('id_event', $id)->exists()
    ) {
        $deleteBlockMessage = 'Event tidak bisa dihapus karena sudah ada pendaftarnya.';
    } else {
    DB::table('daftar_event')
        ->where('id_event', $id)
        ->delete();

    return redirect('/events')
        ->with('success', 'Event berhasil dihapus!');
    }

    if ($deleteBlockMessage) {
        return redirect('/delete_event/' . $id)
            ->with('delete_event_error', $deleteBlockMessage);
    }
});

Route::get('/delete_event/{id}', function ($id) {

        abort_unless(session('user_id'), 403);

     $event = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    if (!$event) {
        return back()->withErrors(['Event tidak ditemukan!']);
    }

    if(session('user_id') == $event->id_user){

    if ($event->status === 'aktif') {
        $deleteBlockMessage = 'Event yang masih aktif tidak bisa dihapus.';
    } elseif (
        DB::table('peserta')->where('id_event', $id)->exists()
        || DB::table('tiket')->where('id_event', $id)->exists()
    ) {
        $deleteBlockMessage = 'Event tidak bisa dihapus karena sudah ada pendaftarnya.';
    } else {
        $deleteBlockMessage = null;
    }

    return view('event/delete', compact('event', 'deleteBlockMessage'));
    }else {
        return back()->withErrors(['Delete Gagal!']);
    }

    });

Route::get('/detail_event/{id}', function ($id) {

    $event = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    return view('event/detail_event',compact('event'));
    });

Route::get('/admin/detail_event_admin/{id}', function ($id) {

    abort_unless(session('admin_id'), 403);
    
    $event = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    return view('/admin/detail_event',compact('event'));
    });

//======= BAGIAN E-TICKET =======

Route::get('/pembayaran/{id}', function ($id) {

    abort_unless(session('user_id'), 403);
    abort_unless((int) $id === (int) session('user_id'), 403);

    $user = DB::table('akun_user')
    ->where('id_user', $id)
    ->first();

    $kategori = DB::table('daftar_event')
    ->select('jenis_event')
    ->distinct()
    ->get();

    $tiket = DB::table('tiket')
    ->join('daftar_event', 'tiket.id_event', '=', 'daftar_event.id_event')
    ->leftjoin('pembayaran', 'tiket.id_tiket', '=', 'pembayaran.id_tiket')
    ->where('tiket.id_user', session('user_id'))         
    ->get();

    $peserta = DB::table('peserta')
    ->join('daftar_event', 'peserta.id_event', '=', 'daftar_event.id_event')
    ->leftjoin('pembayaran', 'peserta.id_peserta', '=', 'pembayaran.id_peserta')
    ->where('peserta.id_user', session('user_id'))
    ->get();

    return view('tampilan/pembayaran', compact('tiket','peserta','kategori'));

    });

Route::get('/detail_tiket/{id}', function ($id) {

    abort_unless(session('user_id'), 403);

    if(session('user_id')){

    $event = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    if (!$event) {
            return back()->withErrors(['Event tidak ditemukan!']);
        }

    return view('tiket/detail',compact('event'));
    }

    else {
        return back()->withErrors(['Hanya akun user yang dapat mengakses!']);
    }
    });

Route::post('/detail_tiket/{id}', function (Request $request,$id) {

    abort_unless(session('user_id'), 403);

    $request->validate([
    'jumlah' => 'required|numeric|min:1'
    ], [
    'jumlah.required' => 'jumlah wajib diisi!',
    'jumlah.numeric' => 'jumlah wajib diisi angka!',
    'jumlah.min' => 'jumlah pembelian minimal adalah 1!',

    ]);

    $tiket = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    if (!$tiket || $tiket->status != 'aktif') {
    abort(404);
    }

    do {
        $nomor = 'TKT-' . random_int(100000, 999999);
    } while (
        DB::table('tiket')->where('nomor_tiket', $nomor)->exists()
    );


    $id_tiket= DB::table('tiket')
                ->insertGetId([
                    'id_event' => $id,
                    'id_user' => session('user_id'),
                    'nomor_tiket' => $nomor,
                    'jumlah' => $request->jumlah,
                ]);

    return redirect('pembayaran_tiket/'. $id_tiket);
    });

Route::get('/data_tiket_berhasil/{id}', function ($id) {

    abort_unless(session('user_id'), 403);

    if(session('user_id')){

    $tiket = DB::table('tiket')
    ->where('id_tiket', $id)
    ->where('id_user', session('user_id'))
    ->first();

    abort_if(!$tiket, 404);

    $user = DB::table('akun_user')
    ->where('id_user', session('user_id'))
    ->first();

    return view('tiket/data_tiket_berhasil',compact('tiket','user'));

    }else {
        return back()->withErrors(['Hanya akun user yang dapat mengakses!']);
    }
    });

//======= BAGIAN PESERTA =======

Route::get('/detail_peserta/{id}', function ($id) {

    abort_unless(session('user_id'), 403);

    $event = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    if (!$event) {
            return back()->withErrors(['Event tidak ditemukan!']);
        }

    return view('peserta/detail',compact('event'));
    });

Route::post('/detail_peserta/{id}', function (Request $request,$id) {

    abort_unless(session('user_id'), 403);

    $peserta = DB::table('daftar_event')
    ->where('id_event', $id)
    ->first();

    if (!$peserta || $peserta->status != 'aktif') {
    abort(404);
    }

    $id_peserta= DB::table('peserta')
                ->insertGetId([
                    'id_event' => $id,
                    'id_user' => session('user_id'),
                    'status_pendaftaran' => 'aktif',
                ]);
    

    return redirect('pembayaran_tiket_peserta/'. $id_peserta);
    });

Route::get('/data_peserta_berhasil/{id}', function ($id) {

    abort_unless(session('user_id'), 403);

    if(session('user_id')){

    $peserta = DB::table('peserta')
    ->where('id_peserta', $id)
    ->where('id_user', session('user_id'))
    ->first();

    abort_if(!$peserta, 404);

    if(!$peserta){
    return 'Peserta tidak ditemukan dengan ID: '.$id;
    }

    $user = DB::table('akun_user')
    ->where('id_user', session('user_id'))
    ->first();

    return view('/peserta/data_peserta_berhasil',compact('peserta','user'));

    }else {
        return back()->withErrors(['Hanya akun user yang dapat mengakses!']);
    }
    });

//======= BAGIAN PEMBAYARAN =======

Route::get('/tiket_saya/{id}', function ($id) {

    if ($id != session('user_id')) {
        abort(403);
    }

    if(session('user_id')){

    $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

    $kategori = DB::table('daftar_event')
    ->select('jenis_event')
    ->distinct()
    ->get();

    $tiket = DB::table('tiket')
    ->join('daftar_event', 'tiket.id_event', '=', 'daftar_event.id_event')
    ->leftjoin('pembayaran', 'tiket.id_tiket', '=', 'pembayaran.id_tiket')
    ->where('tiket.id_user', session('user_id'))         
    ->get();

    $peserta = DB::table('peserta')
    ->join('daftar_event', 'peserta.id_event', '=', 'daftar_event.id_event')
    ->leftjoin('pembayaran', 'peserta.id_peserta', '=', 'pembayaran.id_peserta')
    ->where('peserta.id_user', session('user_id'))
    ->get();

    return view('tampilan/tiket_saya',compact('tiket','peserta','kategori'));
    
    }else{
        return redirect('login');
    }
    });

Route::get('/riwayat_tiket/{id}', function ($id) {

    abort_unless(session('user_id'), 403);

    if(session('user_id')){

    $user = DB::table('akun_user')
        ->where('id_user', session('user_id'))
        ->first();

    $kategori = DB::table('daftar_event')
    ->select('jenis_event')
    ->distinct()
    ->get();

    $tiket = DB::table('tiket')
    ->leftJoin('daftar_event', 'tiket.id_event', '=', 'daftar_event.id_event')
    ->leftJoin('pembayaran', 'tiket.id_tiket', '=', 'pembayaran.id_tiket')
    ->where('tiket.id_user', session('user_id'))
    ->select(
        'tiket.*',
        'daftar_event.nama_event',
        'daftar_event.tanggal_event',
        'daftar_event.htm',
        'pembayaran.status_pembayaran'
    )
    ->get();

    $peserta = DB::table('peserta')
    ->join('daftar_event', 'peserta.id_event', '=', 'daftar_event.id_event')
    ->join('akun_user', 'peserta.id_user', '=', 'akun_user.id_user')
    ->leftJoin('pembayaran', 'peserta.id_peserta', '=', 'pembayaran.id_peserta')
    ->where('peserta.id_user', session('user_id'))
    ->select(
        'peserta.*',
        'akun_user.nama as nama_peserta',
        'daftar_event.nama_event',
        'daftar_event.tanggal_event',
        'daftar_event.harga',
        'pembayaran.status_pembayaran'
    )
    ->get();

    return view('tampilan/riwayat',compact('peserta','tiket','kategori'));
    
    }else{
        return redirect('login');
    }
    });

Route::get('/pembayaran_tiket/{id}', function($id){

    abort_unless(session('user_id'), 403);

        $tiket = DB::table('tiket')
            ->join('daftar_event', 'tiket.id_event', '=', 'daftar_event.id_event')
            ->where('tiket.id_tiket', $id)
            ->where('tiket.id_user', session('user_id'))
            ->first();

        if($tiket){

        $pembayaranLama = DB::table('pembayaran')
            ->where('id_tiket', $id)
            ->where('id_user', session('user_id'))
            ->orderByDesc('id_pembayaran')
            ->first();

        if($pembayaranLama && in_array($pembayaranLama->status_pembayaran, ['pending', 'berhasil'])){
            return redirect('/transaksi/'.$pembayaranLama->id_pembayaran);
        }

        $ptiket = DB::table('pembayaran')->insertGetId([
            'id_user' => session('user_id'),
            'id_tiket' => $id,
            'id_peserta' => null,
            'total_pembayaran' => $tiket->jumlah * $tiket->htm,
            'status_pembayaran' => 'pending',
            'tanggal_pembayaran' => now()->toDateString()
        ]);

        return redirect('/data_tiket_berhasil/'.$id);
        } else {
            abort(404);
        }
        
    });

Route::get('/pembayaran_tiket_peserta/{id}', function($id){

    abort_unless(session('user_id'), 403);

        $peserta = DB::table('peserta')
            ->join('daftar_event', 'peserta.id_event', '=', 'daftar_event.id_event')
            ->where('peserta.id_peserta', $id)
            ->where('peserta.id_user', session('user_id'))
            ->first();
            
        if($peserta){

        $pembayaranLama = DB::table('pembayaran')
            ->where('id_peserta', $id)
            ->where('id_user', session('user_id'))
            ->orderByDesc('id_pembayaran')
            ->first();

        if($pembayaranLama && in_array($pembayaranLama->status_pembayaran, ['pending', 'berhasil'])){
            return redirect('/transaksi/'.$pembayaranLama->id_pembayaran);
        }

        $ppeserta = DB::table('pembayaran')->insertGetId([
            'id_user' => session('user_id'),
            'id_tiket' => null,
            'id_peserta' => $id,
            'total_pembayaran' =>$peserta->harga,
            'status_pembayaran' => 'pending',
            'tanggal_pembayaran' => now()->toDateString()
        ]);

        return redirect('/data_peserta_berhasil/'.$id);

    } 
});

Route::get('/transaksi/{id}', function ($id) {

    abort_unless(session('user_id'), 403);

    $transaksi = DB::table('pembayaran')
        ->leftJoin('peserta', 'pembayaran.id_peserta', '=', 'peserta.id_peserta')
        ->leftJoin('tiket', 'pembayaran.id_tiket', '=', 'tiket.id_tiket')
        ->where('pembayaran.id_pembayaran', $id)
        ->where('pembayaran.id_user', session('user_id'))
        ->select(
            'pembayaran.*',
            'peserta.id_peserta',
            'peserta.id_event',
            'tiket.id_tiket'
        )
        ->first();

    if (!$transaksi) {
        return redirect('/pembayaran');
    }

    return view('pembayaran/transaksi', compact('transaksi'));
});

// KELOLA BERITA
Route::prefix('admin/berita')->group(function () {

    // Menampilkan berita
    Route::get('/', function (Request $request) {

        abort_unless(session('admin_id'), 403);

        $berita = DB::table('berita');

        if ($request->filter == 'publikasi') {
            $berita->where('status_berita', 'publikasi');
        } elseif ($request->filter == 'draft') {
            $berita->where('status_berita', 'draft');
        }

        if ($request->search) {
            $berita->where('judul_berita', 'like', '%' . $request->search . '%');
        }

        $berita = $berita->orderBy('created_at', 'desc')->get();

        $jberita = DB::table('berita')->count();

        $publish = DB::table('berita')
        ->where('status_berita','publikasi')
        ->count();

        $draft = DB::table('berita')
        ->where('status_berita','draft')
        ->count();

        $data=compact(
            'berita',
            'jberita',
            'publish',
            'draft'
        );

        return view('admin.berita', $data);
    })->name('admin.berita.index');


    // Halaman tambah berita
    Route::get('/tambah', function () {
        abort_unless(session('admin_id'), 403);

        return view('admin.tambah_berita');
    })->name('admin.berita.create');


    // Simpan berita
    Route::post('/simpan', function (Request $request) {
        abort_unless(session('admin_id'), 403);

        $request->validate([
            'judul_berita' => 'required|max:150',
            'gambar_berita' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'isi_berita' => 'required',
            'status_berita' => 'required|in:draft,publikasi'
        ]);

        $gambar = $request->file('gambar_berita')
            ->store('berita', 'public');

        DB::table('berita')->insert([
            'id_admin' => session('admin_id'),
            'judul_berita' => $request->judul_berita,
            'gambar_berita' => $gambar,
            'isi_berita' => $request->isi_berita,
            'status_berita' => $request->status_berita,
            'tanggal_publikasi' => $request->status_berita == 'publikasi'
                ? now() : null,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/admin/berita');
    })->name('admin.berita.store');


    // Halaman edit berita
    Route::get('/edit/{id}', function ($id) {
        abort_unless(session('admin_id'), 403);

        $berita = DB::table('berita')
            ->where('id_berita', $id)
            ->first();

        abort_if(!$berita, 404);

        return view('admin.edit_berita', compact('berita'));
    })->name('admin.berita.edit');


    // Update berita
    Route::post('/update/{id}', function (Request $request, $id) {
        abort_unless(session('admin_id'), 403);

        $request->validate([
            'judul_berita' => 'required|max:150',
            'gambar_berita' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isi_berita' => 'required',
            'status_berita' => 'required|in:draft,publikasi'
        ]);

        $berita = DB::table('berita')
            ->where('id_berita', $id)
            ->first();

        abort_if(!$berita, 404);

        $gambar = $berita->gambar_berita;

        if ($request->hasFile('gambar_berita')) {
            $gambar = $request->file('gambar_berita')
                ->store('berita', 'public');
        }

        DB::table('berita')
            ->where('id_berita', $id)
            ->update([
                'judul_berita' => $request->judul_berita,
                'gambar_berita' => $gambar,
                'isi_berita' => $request->isi_berita,
                'status_berita' => $request->status_berita,
                'tanggal_publikasi' => $request->status_berita == 'publikasi'
                    ? ($berita->tanggal_publikasi ?? now()) : null,
                'updated_at' => now()
            ]);

        if ($gambar != $berita->gambar_berita) {
            Storage::disk('public')->delete($berita->gambar_berita);
        }

        return redirect('/admin/berita');
    })->name('admin.berita.update');


    // Ubah status berita
    Route::post('/status/{id}', function (Request $request, $id) {
        abort_unless(session('admin_id'), 403);

        $request->validate([
            'status_berita' => 'required|in:draft,publikasi'
        ]);

        $berita = DB::table('berita')
            ->where('id_berita', $id)
            ->first();

        abort_if(!$berita, 404);

        DB::table('berita')
            ->where('id_berita', $id)
            ->update([
                'status_berita' => $request->status_berita,
                'tanggal_publikasi' => $request->status_berita == 'publikasi'
                    ? ($berita->tanggal_publikasi ?? now()) : null,
                'updated_at' => now()
            ]);

        return redirect('/admin/berita');
    })->name('admin.berita.status');


    // Hapus berita
    Route::post('/hapus/{id}', function ($id) {
        abort_unless(session('admin_id'), 403);

        $berita = DB::table('berita')
            ->where('id_berita', $id)
            ->first();

        abort_if(!$berita, 404);

        DB::table('berita')
            ->where('id_berita', $id)
            ->delete();

        Storage::disk('public')->delete($berita->gambar_berita);

        return redirect('/admin/berita');
    })->name('admin.berita.destroy');

    });

Route::get('/berita/{id}', function ($id) {
    $berita = DB::table('berita')
       ->where('id_berita', $id)
       ->where('status_berita', 'publikasi')
       ->first();


    abort_if(!$berita, 404);


    return view('tampilan.detail_berita', compact('berita'));
    })->whereNumber('id');


Route::get('/cek-midtrans', function(){

    \Midtrans\Config::$serverKey = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = config('midtrans.is_production');
    \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
    \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

    return 'Konfigurasi Midtrans berhasil dibaca!';
    });

Route::post('/buat-snap-token/{id}', function($id){

    abort_unless(session('user_id'), 403);

    $pembayaran = DB::table('pembayaran')
        ->where('id_pembayaran', $id)
        ->where('id_user', session('user_id'))
        ->where('status_pembayaran', 'pending')
        ->first();

    if(!$pembayaran){
        return response()->json(['error' => 'Pembayaran tidak ditemukan'], 404);
    }

    \Midtrans\Config::$serverKey = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = config('midtrans.is_production');
    \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
    \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

    $params = [
        'transaction_details' => [
            'order_id' => 'PAY-'.$pembayaran->id_pembayaran.'-'.time(),
            'gross_amount' => (int) $pembayaran->total_pembayaran,
        ]
    ];

    $snapToken = \Midtrans\Snap::getSnapToken($params);

    return response()->json([
        'snap_token' => $snapToken
    ]);
    });

Route::post('/midtrans-notification', function(Request $request){

    $notif = $request->all();

    // Validasi data notifikasi
    if(!isset($notif['order_id'], $notif['status_code'], 
              $notif['gross_amount'], $notif['signature_key'])){
        return response()->json(['message' => 'Data notifikasi tidak lengkap'], 400);
    }

    // Verifikasi signature Midtrans
    $serverKey = config('midtrans.signature_secret_key');

    $signature = hash('sha512',
        $notif['order_id'] .
        $notif['status_code'] .
        $notif['gross_amount'] .
        $serverKey
    );

    if($signature !== $notif['signature_key']){
        return response()->json(['message' => 'Signature tidak valid'], 403);
    }

    // Tentukan status pembayaran
    $transaction_status = $notif['transaction_status'];
    $fraud_status = $notif['fraud_status'] ?? null;

    if($transaction_status == 'settlement'){
        $status_pembayaran = 'berhasil';
    }
    elseif($transaction_status == 'capture' && $fraud_status == 'accept'){
        $status_pembayaran = 'berhasil';
    }
    elseif($transaction_status == 'pending'){
        $status_pembayaran = 'pending';
    }
    elseif(in_array($transaction_status, ['deny', 'cancel', 'expire'])){
        $status_pembayaran = 'gagal';
    }
    else{
        return response()->json(['message' => 'Status tidak diproses'], 200);
    }

    // Ambil ID pembayaran dari order_id
    preg_match('/^PAY-(\d+)-\d+$/', $notif['order_id'], $match);

    if(!isset($match[1])){
        return response()->json(['message' => 'Order ID tidak valid'], 400);
    }

        // Update database
    DB::table('pembayaran')
        ->where('id_pembayaran', $match[1])
        ->update([
            'status_pembayaran' => $status_pembayaran
        ]);

    // Kirim email jika pembayaran berhasil dan belum pernah dikirim
    if($status_pembayaran == 'berhasil'){

        // Ambil data pembayaran
        $pembayaran = DB::table('pembayaran')
            ->where('id_pembayaran', $match[1])
            ->first();

        // Cek apakah email belum pernah dikirim
        if($pembayaran && $pembayaran->email_terkirim == 0){

            // Ambil data pengguna
            $user = DB::table('akun_user')
                ->where('id_user', $pembayaran->id_user)
                ->first();

            // Ambil ID event dari tiket atau peserta
            if($pembayaran->id_tiket != null){

                $tiket = DB::table('tiket')
                    ->where('id_tiket', $pembayaran->id_tiket)
                    ->first();

                $id_event = $tiket->id_event;

            }
            else{

                $peserta = DB::table('peserta')
                    ->where('id_peserta', $pembayaran->id_peserta)
                    ->first();

                $id_event = $peserta->id_event;

            }

            // Ambil nama event
            $event = DB::table('daftar_event')
                ->where('id_event', $id_event)
                ->first();

            // Kirim email
            Mail::to($user->email)->send(
                new PembayaranBerhasil(
                    $user->nama,
                    $event->nama_event,
                    $pembayaran->id_pembayaran,
                    $pembayaran->total_pembayaran,
                    $pembayaran->status_pembayaran
                )
            );

            // Tandai email sudah dikirim
            DB::table('pembayaran')
                ->where('id_pembayaran', $match[1])
                ->update([
                    'email_terkirim' => 1
                ]);

        }

    }

    return response()->json(['message' => 'Notifikasi berhasil diproses'], 200);
    });

Route::get('/tes-email', function () {

    Mail::raw('Ini adalah tes email dari Laravel Event!', function ($message) {
        $message->to('krisnadias18@gmail.com')
                ->subject('Tes Email Laravel');
    });

    return 'Email berhasil dikirim!';
    });
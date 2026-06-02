<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Models\Alat;
use App\Models\Backup;
use App\Models\Peminjaman_user;
use App\Models\Peminjaman;
use App\Models\BarcodeModel;
use App\Models\Permintaan;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Milon\Barcode\Facades\DNS1DFacade as DNS1D;

class MyprojectController extends Controller
{
    public function index()
    {
        $alat = Alat::paginate(10);
        $data = Backup::all();
        return view('pages.home_page', compact('alat', 'data'));
    }

    public function user()
    {
        $user = User::all();
        return view('pages.Data.Data_user', compact('user'));
    }

    public function alat()
    {
        $alat = Alat::all();
        return view('pages.Data.Data_alat', compact('alat'));
    }

    public function cari_alat(Request $request)
    {
        $search = $request->query('search', '');

        if ($search) {
            $alat = Alat::where('nama_alat', 'like', '%' . $search . '%')
                ->orWhere('kategori', 'like', '%' . $search . '%')
                ->get();
        } else {
            $alat = Alat::all();
        }

        return view('pages.Data.Data_alat', compact('alat', 'search'));
    }

    public function peminjaman()
    {
        return view('pages.Data.Data_peminjaman');
    }
    public function informasi_peminjaman()
    {
        $permintaan = Permintaan::where('id_user', Auth::user()->id)->get();
        $peminjaman_user = Peminjaman_user::where('id_user', Auth::user()->id)->get();
        $activity = Activity::where('id_user', Auth::user()->id)->get();
        return view('pages.peminjaman', compact('peminjaman_user', 'permintaan', 'activity'));
    }
    public function auth()
    {
        return view('pages.auth');
    }

    public function permintaan()
    {
        $data = Permintaan::all();
        return view('pages.permintaan', compact('data'));
    }

    public function pengaturan()
    {
        return view('pages.pengaturan');
    }

    public function riwayat()
    {
        $activity = Activity::all();
        $permintaan = Permintaan::where('id_user', Auth::user()->id)->get();
        $pmj = Peminjaman_user::where('id_user', Auth::user()->id)->get();
        return view('pages.riwayat', compact('permintaan', 'pmj', 'activity'));
    }

    public function proses_register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'User' // default
        ]);

        return redirect('/auth')->with('success', 'register berhasil');
    }

    public function proses_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3'
        ]);

        $data = $request->only('email', 'password');

        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Login berhasil!');
        } else {
            return back()->with('error', 'email atau password salah');
        };
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/auth')->with('success', 'Logout successfully!');
    }
    public function proses_tambah_barang(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required',
            // 'foto' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        // echo "nama:".$request->nama_alat;
        // echo "jumlah:" .$request->jumlah;
        // echo "kategori:".$request->kategori;

        // $foto = null;

        // if ($request->hasFile('foto')) {
        //     $foto = $request->file('foto')->store('alat', 'public');
        // }

        Alat::create([
            'nama_alat' => $request->nama_alat,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            // 'foto' => $foto
        ]);

        return back()->with('berhasil_ditambahkan', 'Data berhasil ditambahkan');
    }

    public function proses_tambah_user(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);
        return redirect()->back()->with('success', 'User berhasil ditambahkan!');
    }
    public function proses_permintaan(Request $request)
    {
        $user = Auth::user();
        Permintaan::create([
            'nama_alat' => $request->nama_alat,
            'id_alat' => $request->id_alat,
            'id_user' => Auth::user()->id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembalikan' => $request->tanggal_kembalikan,
            'keterangan' => $request->keterangan,
            'nama_peminjam' => $user->name,

        ]);
        Backup::create([
            'nama_alat' => $request->nama_alat,
            'id_alat' => $request->id_alat,
            'id_user' => Auth::user()->id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembalikan' => $request->tanggal_kembalikan,
            'keterangan' => $request->keterangan,
            'nama_peminjam' => $user->name
        ]);

        Activity::create([
            'id_user' => Auth::user()->id,
            'nama_user' => $user->name,
            'activity' => 'Mengajukan Permintaan Peminjaman',
            'status' => 'Menunggu Konfirmasi',
            'nama_petugas' => '-',
            'nama_barang' => $request->nama_alat,
            'jumlah' => $request->jumlah
        ]);

        return redirect()->back()->with('success', 'Permintaan berhasil diajukan!');
    }


    // }
    public function proses_hapus_barang($id)
    {
        Alat::findOrfail($id)->delete();
        return back()->with('berhasil_dihapus', 'Berhasil dihapus');
    }

    public function proses_edit_barang(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required'
        ]);

        $alat = Alat::findOrfail($id);

        $alat->nama_alat = $request->nama_alat;
        $alat->kategori = $request->kategori;
        $alat->jumlah = $request->jumlah;

        $alat->save();
        return back()->with('berhasil_edit_alat', 'berhasil!!');
    }

    public function proses_setujui_peminjaman($id)
    {
        $barcode = 'PMJ-' . time();
        $data = Permintaan::findOrfail($id);
        $data->status = 'Diterima';
        $data->barcode = $barcode;
        $data->feedback = 'Halo kk🙌,Permintaan Peminjaman Anda Telah Kami Setujui Silahkan Mengambil Barang Di Kantor Terdekat';
        $data->save();

        $item = Backup::findOrfail($id);
        $item->delete();

        Activity::create([
            'id_user' => $data->id_user,
            'nama_user' => $data->nama_peminjam,
            'activity' => 'Permintaan Peminjaman Disetujui',
            'status' => 'Diterima',
            'nama_petugas' => Auth::user()->name,
            'nama_barang' => $data->nama_alat,
            'jumlah' => $data->jumlah
        ]);

        return back()->with('success', 'berhasil konfirmasi');
    }

    public function proses_peminjaman() {}

    public function proses_tolak_peminjaman($id)
    {
        $data = Permintaan::findOrFail($id);
        $data->status = 'Ditolak';
        $data->save();

        $item = Backup::findOrfail($id);
        $item->delete();

        Activity::create([
            'id_user' => $data->id_user,
            'nama_user' => $data->nama_peminjam,
            'activity' => 'Permintaan Peminjaman Ditolak',
            'status' => 'Ditolak',
            'nama_petugas' => Auth::user()->name,
            'nama_barang' => $data->nama_alat,
            'jumlah' => $data->jumlah
        ]);

        return redirect()->back()->with('success', 'Berhasil Menolak');
    }

    //peminjaman

    public function hapus_data_peminjaman($id)
    {
        $data = Peminjaman::findOrfail($id);
        $data->delete();
        return redirect()->back()->with('success', 'Berhasil Menghapus Barang');
    }

    public function update_info(Request $request)
    {
        $data = Auth::user();

        $data->name = $request->name;
        $data->email = $request->email;

        //  hanya update password kalau diisi
        if (!empty($request->password)) {
            $data->password = Hash::make($request->password);
        }

        $data->save();

        return redirect()->back()->with('success', 'Berhasil update');
    }

    public function hapus_data_permintaan_peminjaman($id)
    {
        echo 'hai';
    }
    public function scan(Request $request)
    {
        $barcode = $request->barcode;

        echo $barcode;
    }
    public function proses_kembalikan_barang($id)
    {
        $peminjaman = Peminjaman::findOrfail($id);

        $peminjaman_user = Peminjaman_user::findOrfail($id);

        $alat = Alat::findOrfail($peminjaman_user->id_alat);

        // tambah stok
        $alat->jumlah += $peminjaman_user->jumlah;
        $alat->save();

        // hapus data peminjaman
        $peminjaman->delete();
        $peminjaman_user->delete();

        Activity::create([
            'id_user' => Auth::user()->id,
            'nama_user' => Auth::user()->name,
            'activity' => 'Mengembalikan Barang',
            'status' => 'Dikembalikan',
            'nama_petugas' => Auth::user()->name,
            'nama_barang' => $peminjaman_user->nama_alat,
            'jumlah' => $peminjaman_user->jumlah
        ]);

        return back()->with('success', 'barang berhasil dikembalikan');
    }

    public function downloadBarcode($id)
    {
        $data = Permintaan::findOrFail($id);

        $barcodeImage = DNS1D::getBarcodePNG($data->barcode, 'C128');
        $barcodeData = base64_decode($barcodeImage);
        $barcodeImg = imagecreatefromstring($barcodeData);

        // ukuran card
        $cardWidth = 700;
        $cardHeight = 500;

        $img = imagecreatetruecolor($cardWidth, $cardHeight);

        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        $blue = imagecolorallocate($img, 13, 110, 253);

        imagefill($img, 0, 0, $white);

        // Header
        imagefilledrectangle($img, 0, 0, $cardWidth, 60, $blue);

        imagestring($img, 5, 280, 20, 'E-PINJAM', $white);

        // Barcode
        imagecopyresampled(
            $img,
            $barcodeImg,
            150,
            90,
            0,
            0,
            400,
            100,
            imagesx($barcodeImg),
            imagesy($barcodeImg)
        );

        // Kode Barcode
        imagestring(
            $img,
            5,
            280,
            200,
            $data->barcode,
            $black
        );

        // Detail
        imagestring($img, 5, 50, 270, 'Nama Peminjam : ' . $data->nama_peminjam, $black);
        imagestring($img, 5, 50, 320, 'Alat Dipinjam : ' . $data->nama_alat, $black);
        imagestring($img, 5, 50, 370, 'Jumlah Alat : ' . $data->jumlah, $black);

        ob_start();
        imagepng($img);
        $imageData = ob_get_clean();

        imagedestroy($barcodeImg);
        imagedestroy($img);

        return response($imageData)
            ->header('Content-Type', 'image/png')
            ->header(
                'Content-Disposition',
                'attachment; filename="barcode_' . $data->barcode . '.png"'
            );
    }

    public function scanBarcode(Request $request)
    {
        $data = Permintaan::where('barcode', $request->barcode)->first();

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Barcode tidak ditemukan'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $data->id,
                'barcode' => $data->barcode,
                'nama_peminjam' => $data->nama_peminjam,
                'nama_alat' => $data->nama_alat,
                'jumlah' => $data->jumlah
            ]
        ]);
    }

    public function proses_konfirmasi(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:permintaan,id'
        ]);

        $data = Permintaan::findOrFail($request->id);

        // echo $data->id;

        $data->status = 'Dikonfirmasi';
        $data->save();

        $alat = Alat::findOrFail($data->id_alat);

        // Cek stok apakah cukup
        if ($alat->jumlah < $data->jumlah) {
            return back()->with('error', 'Stok barang tidak mencukupi');
        }

        // Kurangi stok saat barang diambil
        $alat->jumlah -= $data->jumlah;
        $alat->save();

        // // Buat record Peminjaman
        Peminjaman::create([
            'nama_peminjam' => $data->nama_peminjam,
            'nama_alat' => $data->nama_alat,
            'id_user' => $data->id_user,
            'id_alat' => $data->id_alat,
            'jumlah' => $data->jumlah,
            'tanggal_pinjam' => $data->tanggal_pinjam,
            'tanggal_kembalikan' => $data->tanggal_kembalikan,
            'barcode' => $data->barcode,
            'id_permintaan' => $request->id,
        ]);

        // // Buat record Peminjaman_user
        Peminjaman_user::create([
            'nama_peminjam' => $data->nama_peminjam,
            'nama_alat' => $data->nama_alat,
            'id_user' => $data->id_user,
            'id_alat' => $data->id_alat,
            'jumlah' => $data->jumlah,
            'tanggal_pinjam' => $data->tanggal_pinjam,
            'tanggal_kembalikan' => $data->tanggal_kembalikan,
            'barcode' => $data->barcode,
            'id_permintaan' => $request->id,
        ]);

        // // // Hapus dari backup
        // $item = Backup::findOrFail($data->id);
        // $item->delete();
        return redirect('/informasi_peminjaman')
            ->with('berhasil_konfirmasi', 'Barang berhasil dikonfirmasi dan diambil');
    }

    public function activity()
    {
        $activity = Activity::all();
        return view('pages.activity', compact('activity'));
    }

    public function proses_pengembalian(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);
        $peminjaman_user = Peminjaman_user::where('id_permintaan', $request->id)->first();
        $peminjaman = Peminjaman::where('id_permintaan', $request->id)->first();
        $alat = Alat::findOrFail($peminjaman_user->id_alat);

        // Tambah stok kembali
        $alat->jumlah += $peminjaman->jumlah;
        $alat->save();

        // Hapus data peminjaman
        // $peminjaman_user->delete();
        $peminjaman->delete();

        Activity::create([
            'id_user' => Auth::user()->id,
            'nama_user' => $peminjaman->nama_peminjam,
            'activity' => 'Mengembalikan Barang',
            'status' => 'Dikembalikan',
            'nama_petugas' => Auth::user()->name,
            'nama_barang' => $peminjaman->nama_alat,
            'jumlah' => $peminjaman->jumlah
        ]);

        return redirect('/informasi_peminjaman')
            ->with('berhasil_pengembalian', 'Barang berhasil dikembalikan');
    }

    public function scan_barcode(Request $request)
    {
        $data = Peminjaman::where('barcode', $request->barcode)->first();

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Barcode tidak ditemukan'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}

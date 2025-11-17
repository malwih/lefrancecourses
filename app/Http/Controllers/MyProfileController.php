<?php

namespace App\Http\Controllers;

use App\Models\User;
use TCPDF;
use App\Models\Course;
use App\Models\CourseUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Response;

class MyProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('dashboard.myprofile.index', compact('user'));
    }

    public function studentList(Request $request)
    {
       // Get the sort value from the request, default to 'asc' if not provided
       $sort = $request->input('sort', 'asc');

       // Fetch users from the database and apply sorting
       $usersQuery = User::orderBy('name', $sort);

       // Implement search functionality
       $search = $request->input('search');
       if ($search) {
           $usersQuery->where(function ($query) use ($search) {
               $query->where('name', 'like', "%$search%")
                   ->orWhere('email', 'like', "%$search%");
           });
       }

       $users = $usersQuery->paginate(10); // 10 items per page

       return view('dashboard.student.index', [
           'user' => $users,
       ]);
}

    public function edit()
    {
        $user = auth()->user();
        return view('dashboard.myprofile.editprofile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        // Validasi data yang dikirim
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            // Atur validasi lainnya sesuai kebutuhan (misal: 'password' => 'required|confirmed|min:6')
        ]);

        // Perbarui informasi profil
        $user->name = $validatedData['name'];
        $user->username = $validatedData['username'];
        $user->email = $validatedData['email'];

        // Perbarui password jika diisi dalam form
        if ($request->filled('password')) {
            $user->password = bcrypt($validatedData['password']);
        }

        // Simpan perubahan (jangan dihapus!!)
        $user->save();

        return redirect('/dashboard/myprofile')->with('success', 'Profile has been updated!');
    }

    public function deleteUser(Request $request, $userId)
{
    $user = User::find($userId);

    if (!$user) {
        return redirect()->route('studentList')->with('error', 'User not found.');
    }

    // Perform any additional checks (e.g., preventing self-deletion) if needed

    $user->delete();

    return redirect()->route('studentList')->with('success', 'User deleted successfully.');
}

public function pdfStudent()
    {
        $user = User::all();

        $data = [
            'user' => $user,
        ];

        $pdf = new TCPDF();
        $pdf->SetHeaderData('', 0, 'Student List Report', '');
        $pdf->AddPage();
        $pdf->writeHTML(View::make('dashboard.student.pdfstudent', $data)->render());

        return new Response($pdf->Output('student_list_report.pdf', 'D'), 200, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseUser;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use \Cviebrock\EloquentSluggable\Services\SlugService;


class DashboardCourseController extends Controller
{

    public function index()
    {
        return view('dashboard.courses.index', [
            'courses' => Course::where('user_id', auth()->user()->id)->paginate(10)
        ]);
    }

    public function dashboard()
    {
        $user = Auth::user();
        $courses = $user->courses; // Mengambil daftar course yang sudah diambil oleh user

        return view('dashboard.index', [
            'user' => $user,
            'courses' => $courses,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        // Tidak perlu lagi melewati informasi kategori ke view
        return view('dashboard.courses.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:courses',
            'price' => 'required',
            'term' => 'required|max:255',
            'schedule' => 'required',
            'link_payment' => 'required|max:255',
            'image' => 'image|file|max:51200',
            'body' => 'required',
        ]);

        if ($request->file('image')) {
            // Store in public/storage/course-images
            $imagePath = $request->file('image')->store('course-images', 'public_direct');
            $validatedData['image'] = 'course-images/' . basename($imagePath);
        }

        $validatedData['user_id'] = auth()->user()->id;
        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 100);

        Course::create($validatedData);

        return redirect('/dashboard/courses')->with('success', 'New class has been added!');
    }

    public function show(Course $course)
    {
        return view('dashboard.courses.show', [
            'course' => $course
        ]);
    }

    public function edit(Course $course)
    {
        return view('dashboard.courses.edit', [
            'course' => $course
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $rules = [
            'title' => 'required|max:255',
            'image' => 'image|file|max:51200',
            'body' => 'required',
            'price' => 'required',
            'term' => 'required|max:255',
            'schedule' => 'required',
            'link_payment' => 'required|max:255'
        ];

        if ($request->slug != $course->slug) {
            $rules['slug'] = 'required|unique:courses';
        }

        $validatedData = $request->validate($rules);

        if ($request->file('image')) {
            // Delete old image if exists
            if ($course->image) {
                if (file_exists(public_path('storage/' . $course->image))) {
                    unlink(public_path('storage/' . $course->image));
                } elseif (file_exists(storage_path('app/public/' . $course->image))) {
                    unlink(storage_path('app/public/' . $course->image));
                }
            }
            // Store new image
            $imagePath = $request->file('image')->store('course-images', 'public_direct');
            $validatedData['image'] = 'course-images/' . basename($imagePath);
        }

        if ($request->file('image')) {
            // Sesuaikan pengelolaan gambar sesuai kebutuhan Anda
            // Jangan lupa untuk menghapus gambar yang lama jika diperlukan
            // Contoh: Storage::delete($course->image);
            $validatedData['image'] = $request->file('image')->store('course-images');
        }

        $validatedData['user_id'] = auth()->user()->id;
        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 200);

        $course->update($validatedData);

        return redirect('/dashboard/courses')->with('success', 'Class has been updated!');
    }

    public function destroy(Course $course)
    {
        // Sesuaikan penghapusan file gambar jika diperlukan
        // Contoh: if ($course->image) { Storage::delete($course->image); }

        $course->delete();

        return redirect('/dashboard/courses')->with('success', 'Class has been deleted!');
    }

    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Course::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

    // public function addcourse(Course $course)
    // {
    //     return view('dashboard.addcourse', [
    //         'course' => $course
    //     ]);
    // }

    public function addcourse($courseId = null)
    {
        $courses = Course::where('user_id', '!=', auth()->id())->get();
        $selectedCourse = null;

        if ($courseId) {
            $selectedCourse = Course::find($courseId);
            
            if (!$selectedCourse) {
                return redirect()->route('dashboard')->with('error', 'Course not found.');
            }

            // Check if user is already enrolled in this course
            if (auth()->user()->courses->contains($selectedCourse->id)) {
                return redirect()->route('dashboard')->with('error', 'You are already enrolled in this course.');
            }

            // Ensure price is a number
            if (isset($selectedCourse->price)) {
                // Remove currency symbol and thousand separators, then convert to float
                $selectedCourse->price = (float) preg_replace('/[^0-9]/', '', $selectedCourse->price);
            }
        }

        return view('dashboard.addcourse', [
            'courses' => $courses,
            'selectedCourse' => $selectedCourse
        ]);
    }

    public function takeCourse(Request $request)
    {
        $validatedData = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'schedule' => 'required',
            'price' => 'required',
        ]);

        $user = auth()->user();

        // Periksa apakah pengguna memiliki kursus yang aktif pada CourseUser
        $activeCourse = CourseUser::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();

        if ($activeCourse) {
            return back()->with('error', 'Anda masih memiliki kursus yang aktif lainnya.');
        }

        // Simpan data ke pivot table course_user
        $courseUser = CourseUser::create([
            'course_id' => $validatedData['course_id'],
            'user_id' => $user->id,
            'is_active' => true,
            'is_completed' => false,
        ]);

        if ($courseUser) {
            return redirect()->route('dashboard')->with('success', 'Course added successfully.');
        } else {
            return back()->with('error', 'Failed to add course.');
        }
    }


    public function storeCourse(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'course_id' => 'required|exists:courses,id',
                'schedule' => 'required|string|max:255',
                'price' => 'required|string|max:255',
            ]);

            $user = auth()->user();
            $courseId = $validatedData['course_id'];

            // Check if user is already enrolled in this course
            $existingEnrollment = CourseUser::where('user_id', $user->id)
                ->where('course_id', $courseId)
                ->first();

            if ($existingEnrollment) {
                return back()->with('error', 'You are already enrolled in this course.');
            }

            // Check if user has any active course
            $activeCourse = CourseUser::where('user_id', $user->id)
                ->where('is_active', true)
                ->first();

            if ($activeCourse) {
                return back()->with('error', 'You already have an active course. Please complete it before enrolling in a new one.');
            }

            // Create new enrollment
            $courseUser = CourseUser::create([
                'course_id' => $courseId,
                'user_id' => $user->id,
                'schedule' => $validatedData['schedule'],
                'price' => str_replace(['.', ','], '', $validatedData['price']), // Remove formatting
                'is_active' => true,
                'is_completed' => false,
            ]);

            if ($courseUser) {
                return redirect()->route('dashboard')->with('success', 'Successfully enrolled in the course!');
            }

            return back()->with('error', 'Failed to enroll in the course. Please try again.');

        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}

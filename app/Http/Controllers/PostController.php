<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query();
        
        // Handle search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $searchField = $request->search_field ?? 'subject';
            
            // Search in specific field
            switch ($searchField) {
                case 'subject':
                    $query->where('subject', 'LIKE', "%{$searchTerm}%");
                    break;
                case 'message':
                    $query->where('message', 'LIKE', "%{$searchTerm}%");
                    break;
                case 'name':
                    $query->where('name', 'LIKE', "%{$searchTerm}%");
                    break;
                default:
                    // Default to searching in subject if field is not recognized
                    $query->where('subject', 'LIKE', "%{$searchTerm}%");
            }
        }
        
        // Get posts with pagination
        $posts = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Get statistics
        $todayCount = Post::whereDate('created_at', Carbon::today())->count();
        $totalCount = Post::count();
        
        return view('posts.index', compact('posts', 'todayCount', 'totalCount'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'file' => 'nullable|file|max:10240', // 10MB max
        ]);
        
        $data = $request->only(['name', 'subject', 'message']);
        
        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = time() . '_' . $originalName;
            
            $path = $file->storeAs('uploads', $filename, 'public');
            
            $data['file_name'] = $originalName;
            $data['file_path'] = $filename;
        }
        
        $post = Post::create($data);
        
        return redirect()->route('posts.show', $post)->with('success', 'Added successfully!');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'file' => 'nullable|file|max:10240',
        ]);
        
        $data = $request->only(['name', 'subject', 'message']);
        
        // Handle file upload
        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($post->file_path) {
                Storage::disk('public')->delete('uploads/' . $post->file_path);
            }
            
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $filename = time() . '_' . $originalName;
            
            $path = $file->storeAs('uploads', $filename, 'public');
            
            $data['file_name'] = $originalName;
            $data['file_path'] = $filename;
        }
        
        $post->update($data);
        
        return redirect()->route('posts.show', $post)->with('success', 'Updated successfully!');
    }

    public function destroy(Post $post)
    {
        // Delete associated file if exists
        if ($post->file_path) {
            Storage::disk('public')->delete('uploads/' . $post->file_path);
        }
        
        $post->delete();
        
        return redirect()->route('posts.index')->with('success', 'Deleted successfully!');
    }

    public function destroyMultiple(Request $request)
    {
        $request->validate([
            'post_ids' => 'required|array',
            'post_ids.*' => 'exists:posts,id'
        ]);
        
        $posts = Post::whereIn('id', $request->post_ids)->get();
        
        foreach ($posts as $post) {
            // Delete associated file if exists
            if ($post->file_path) {
                Storage::disk('public')->delete('uploads/' . $post->file_path);
            }
            $post->delete();
        }
        
        $deletedCount = count($request->post_ids);
        $message = $deletedCount === 1 ? '1 post deleted successfully!' : "{$deletedCount} posts deleted successfully!";
        
        return redirect()->route('posts.index')->with('success', $message);
    }

    public function downloadFile(Post $post)
    {
        if (!$post->hasFile()) {
            abort(404, 'File not found');
        }
        
        $filePath = storage_path('app/public/uploads/' . $post->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }
        
        return response()->download($filePath, $post->file_name);
    }
}
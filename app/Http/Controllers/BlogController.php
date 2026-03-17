<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    use ApiResponse;

    // Show all blogs in AdminLTE table
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('admin.blogs.index', compact('blogs'));
    }

    // Show create form
    public function create()
    {
        return view('admin.blogs.create');
    }

    // Store new blog
    public function store(Request $request)
    {
        \Log::info('=== BLOG UPLOAD START ===');
        \Log::info('Request received', [
            'method' => $request->method(),
            'content_type' => $request->header('Content-Type'),
            'has_banner_image' => $request->hasFile('banner_image'),
            'files' => array_keys($request->allFiles()),
        ]);

        try {
            // More lenient validation for diagnosis
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'banner_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
                'tags' => 'nullable|string',
                'location' => 'nullable|string',
                'description' => 'nullable|string',
            ]);

            \Log::info('Validation passed');

            if ($request->hasFile('banner_image')) {
                $file = $request->file('banner_image');
                \Log::info('File found', [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                    'error' => $file->getError(),
                ]);
                
                // Try to store
                $path = $file->store('blogs', 'public');
                \Log::info('File stored successfully', ['path' => $path]);
                $validated['banner_image'] = $path;
            } else {
                \Log::info('No banner image provided');
            }

            Blog::create($validated);
            \Log::info('Blog created successfully');

            return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', [
                'errors' => $e->errors(),
            ]);
            return redirect()->back()->withInput()->withErrors($e->errors());
        } catch (\Exception $e) {
            \Log::error('Blog creation exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile() . ':' . $e->getLine(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // Show edit form
    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    // Update existing blog
    public function update(Request $request, Blog $blog)
    {
        \Log::info('=== BLOG UPDATE START ===', ['blog_id' => $blog->id]);

        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'banner_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
                'tags' => 'nullable|string',
                'location' => 'nullable|string',
                'description' => 'nullable|string',
            ]);

            \Log::info('Validation passed for update');

            if ($request->hasFile('banner_image')) {
                $file = $request->file('banner_image');
                \Log::info('New banner image provided', [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                ]);
                
                // Delete old image if exists
                if ($blog->banner_image) {
                    Storage::disk('public')->delete($blog->banner_image);
                    \Log::info('Old image deleted');
                }
                
                $path = $file->store('blogs', 'public');
                $validated['banner_image'] = $path;
                \Log::info('New image stored', ['path' => $path]);
            }

            $blog->update($validated);
            \Log::info('Blog updated successfully');

            return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed on update', ['errors' => $e->errors()]);
            return redirect()->back()->withInput()->withErrors($e->errors());
        } catch (\Exception $e) {
            \Log::error('Blog update error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile() . ':' . $e->getLine(),
            ]);
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // Delete a blog
    public function destroy(Blog $blog)
    {
        if ($blog->banner_image) {
            Storage::disk('public')->delete($blog->banner_image);
        }
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    }

    // API endpoint for Next.js frontend
    public function apiIndex($id = null)
    {
        if ($id) {
            $blog = Blog::find($id);
            if (!$blog) {
                return $this->notFoundResponse('Blog not found');
            }
            return $this->successResponse($blog, 'Blog retrieved successfully');
        }

        $blogs = Blog::latest()->get();
        return $this->successResponse($blogs, 'Blogs retrieved successfully');
    }

    public function apiShow($id)
    {
        $blog = Blog::findOrFail($id);
        return $this->successResponse($blog, 'Blog retrieved successfully');
    }
}

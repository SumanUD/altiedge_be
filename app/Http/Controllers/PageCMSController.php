<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PageSection;
use App\Models\PageRepeat;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Storage;

class PageCMSController extends Controller
{
    use ApiResponse;

    /**
     * Get all sections for a given page (used by Next.js frontend)
     */
    public function getPageData($page_name)
    {
        $sections = PageSection::where('page_name', $page_name)->get();
        $repeats = PageRepeat::where('page_name', $page_name)->get();

        return $this->successResponse([
            'sections' => $sections,
            'repeats' => $repeats,
        ], 'Page data retrieved successfully');
    }

    /**
     * Update or create a single text section (AdminLTE)
     */
    public function updateSection(Request $request)
    {
        try {
            $validated = $request->validate([
                'page_name' => 'required|string',
                'section_key' => 'required|string',
                'content' => 'nullable|string',
            ]);

            \Log::info('Updating page section', $validated);

            $section = PageSection::updateOrCreate(
                [
                    'page_name' => $validated['page_name'],
                    'section_key' => $validated['section_key'],
                ],
                ['content' => $validated['content']]
            );

            \Log::info('Section updated successfully', ['id' => $section->id]);

            return $this->successResponse($section, 'Section updated successfully');
        } catch (\Exception $e) {
            \Log::error('Page section update failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile() . ':' . $e->getLine(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Store new repeatable section item (testimonial / team member)
     */
    public function storeRepeat(Request $request)
    {
        try {
            $validated = $request->validate([
                'page_name' => 'required|string',
                'section_key' => 'required|string',
                'name' => 'nullable|string',
                'designation' => 'nullable|string',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            \Log::info('Storing page repeat item', [
                'page_name' => $validated['page_name'],
                'section_key' => $validated['section_key'],
                'has_image' => $request->hasFile('image'),
            ]);

            $data = $validated;

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('uploads/page-repeats', 'public');
                $data['image'] = $path;
                \Log::info('Image stored successfully', ['path' => $path]);
            }

            $repeat = PageRepeat::create($data);

            \Log::info('Page repeat created successfully', ['id' => $repeat->id]);

            return $this->successResponse($repeat, 'Item added successfully', 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Page repeat validation failed', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Page repeat store failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile() . ':' . $e->getLine(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Delete a repeatable section item
     */
    public function deleteRepeat($id)
    {
        $repeat = PageRepeat::findOrFail($id);
        if ($repeat->image && Storage::disk('public')->exists($repeat->image)) {
            Storage::disk('public')->delete($repeat->image);
        }
        $repeat->delete();

        return $this->successResponse(null, 'Item deleted successfully');
    }

    /**
     * AdminLTE page loader (shows all content for a page)
     */
    public function edit($page_name)
    {
        $sections = PageSection::where('page_name', $page_name)->get()->keyBy('section_key');
        $repeats = PageRepeat::where('page_name', $page_name)->get()->groupBy('section_key');
        return view('admin.pages.edit', compact('page_name', 'sections', 'repeats'));
    }
}

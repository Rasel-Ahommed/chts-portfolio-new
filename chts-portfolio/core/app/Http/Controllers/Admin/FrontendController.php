<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frontend;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FrontendController extends Controller
{
    public function index()
    {
        $pageTitle = 'Manage Frontend Content';
        $sections = getPageSections(true);

        return view('admin.frontend.index', compact('pageTitle', 'sections'));
    }

    public function frontendSections($key)
    {
        $section = $this->sectionDefinition($key);
        $section = json_decode(json_encode($section));
        $content = Frontend::where('data_keys', $key . '.content')->first();
        $elements = Frontend::where('data_keys', $key . '.element')->latest()->get();
        $pageTitle = $section->name ?? 'Frontend Section';

        return view('admin.frontend.section', compact('section', 'content', 'elements', 'key', 'pageTitle'));
    }

    public function frontendContent(Request $request, $key)
    {
        $section = $this->sectionDefinition($key);
        $type = $request->input('type');

        abort_if(!in_array($type, ['content', 'element'], true), 404);
        abort_if(!isset($section[$type]) || !is_array($section[$type]), 404);

        $schema = $section[$type];
        $rules = $this->buildRules($schema, $key, $type, $request->input('id'));
        $request->validate($rules);

        $frontend = $this->resolveFrontendRow($key, $type, $request->input('id'));
        try {
            $data = $this->buildPayload($request, $schema, $frontend, $key, $type);
        } catch (\Exception $exp) {
            $notify[] = ['error', $exp->getMessage()];
            return back()->withNotify($notify);
        }

        $frontend->data_keys = $key . '.' . $type;
        $frontend->data_values = $data;

        if (array_key_exists('slug', $data)) {
            $frontend->slug = $data['slug'];
        }

        $frontend->save();

        $notify[] = ['success', 'Content updated successfully'];

        if ($type === 'element' && !$request->filled('id') && isset($section['element']['modal']) && $section['element']['modal']) {
            return back()->withNotify($notify);
        }

        return back()->withNotify($notify);
    }

    public function frontendElement($key, $id = null)
    {
        $section = $this->sectionDefinition($key);
        abort_if(!isset($section['element']) || !is_array($section['element']), 404);
        $section = json_decode(json_encode($section));

        $pageTitle = ($section->name ?? 'Frontend') . ' Items';
        $data = null;

        if ($id) {
            $data = Frontend::where('data_keys', $key . '.element')->findOrFail($id);
        }

        return view('admin.frontend.element', compact('section', 'key', 'pageTitle', 'data'));
    }

    public function frontendElementSlugCheck($key, $id = null)
    {
        $section = $this->sectionDefinition($key);
        abort_if(!isset($section['element']) || !is_array($section['element']), 404);

        $exists = Frontend::where('data_keys', $key . '.element')
            ->where('slug', request('slug'))
            ->when($id, function ($query) use ($id) {
                $query->where('id', '!=', $id);
            })
            ->exists();

        return response()->json([
            'exists' => $exists,
        ]);
    }

    public function remove($id)
    {
        $frontend = Frontend::findOrFail($id);
        $key = explode('.', $frontend->data_keys)[0] ?? null;
        $type = explode('.', $frontend->data_keys)[1] ?? null;

        if ($key && in_array($type, ['content', 'element'], true)) {
            $section = getPageSections(true)[$key] ?? null;
            $schema = $section[$type] ?? [];

            if (isset($schema['images']) && is_array($schema['images'])) {
                foreach ($schema['images'] as $imgKey => $imgMeta) {
                    $path = 'assets/images/frontend/' . $key . '/' . ($frontend->data_values->$imgKey ?? '');
                    $thumb = 'assets/images/frontend/' . $key . '/thumb_' . ($frontend->data_values->$imgKey ?? '');
                    file_exists($path) && is_file($path) ? @unlink($path) : false;
                    file_exists($thumb) && is_file($thumb) ? @unlink($thumb) : false;
                }
            }
        }

        $frontend->delete();

        $notify[] = ['success', 'Content removed successfully'];

        return back()->withNotify($notify);
    }

    public function seoEdit()
    {
        $pageTitle = 'SEO Configuration';
        $seo = Frontend::where('data_keys', 'seo.data')->first();
        if (!$seo) {
            $data_values = '{"keywords":[],"description":"","social_title":"","social_description":"","image":null}';
            $data_values = json_decode($data_values, true);
            $frontend = new Frontend();
            $frontend->data_keys = 'seo.data';
            $frontend->data_values = $data_values;
            $frontend->save();
        }

        return view('admin.frontend.seo', compact('pageTitle', 'seo'));
    }

    public function updateSeoContent(Request $request)
    {
        $validated = $request->validate([
            'image' => ['nullable', new FileTypeValidate(['jpeg', 'jpg', 'png'])],
            'keywords' => 'required|array|min:1',
            'keywords.*' => 'required|string',
            'meta_robots' => 'nullable|string',
            'description' => 'required|string',
            'social_title' => 'required|string',
            'social_description' => 'required|string',
        ]);

        $seo = Frontend::where('data_keys', 'seo.data')->first();
        $oldData = $seo->data_values ? json_decode(json_encode($seo->data_values), true) : [];
        $data = array_merge($oldData ?? [], $validated);

        if ($request->hasFile('image')) {
            try {
                $image = fileUploader($request->image, getFilePath('seo'), getFileSize('seo'), $seo?->data_values?->image ?? null);
                $data['image'] = $image;
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the image'];
                return back()->withNotify($notify);
            }
        }

        if (!$seo) {
            $seo = new Frontend();
            $seo->data_keys = 'seo.data';
        }

        $seo->data_values = $data;
        $seo->save();

        $notify[] = ['success', 'SEO content updated successfully'];

        return back()->withNotify($notify);
    }

    protected function sectionDefinition(string $key): array
    {
        $sections = getPageSections(true);
        abort_if(!isset($sections[$key]), 404);

        $section = $sections[$key];
        abort_if(!(bool) ($section['builder'] ?? false), 404);

        return $section;
    }

    protected function resolveFrontendRow(string $key, string $type, $id = null): Frontend
    {
        if ($type === 'content') {
            $frontend = Frontend::where('data_keys', $key . '.content')->first();
            if ($frontend) {
                return $frontend;
            }
        }

        if ($id) {
            return Frontend::where('data_keys', $key . '.' . $type)->findOrFail($id);
        }

        $frontend = new Frontend();
        $frontend->data_keys = $key . '.' . $type;

        return $frontend;
    }

    protected function buildRules(array $schema, string $key, string $type, $id = null): array
    {
        $rules = [];

        foreach ($schema as $field => $definition) {
            if (in_array($field, ['modal', 'seo'], true)) {
                continue;
            }

            if ($field === 'images' && is_array($definition)) {
                foreach ($definition as $imgKey => $imgMeta) {
                    $rules['image_input.' . $imgKey] = ['nullable', new FileTypeValidate(['jpeg', 'jpg', 'png'])];
                }
                continue;
            }

            if ($field === 'select' && is_array($definition)) {
                $selectName = $definition['name'] ?? 'select';
                $rules[$selectName] = ['required', 'string'];
                continue;
            }

            if ($definition === 'slug' || $field === 'slug') {
                $rules[$field] = [
                    'required',
                    'string',
                    Rule::unique('frontends', 'slug')->where(function ($query) use ($key, $type) {
                        return $query->where('data_keys', $key . '.' . $type);
                    })->ignore($id),
                ];
                continue;
            }

            if (in_array($definition, ['text', 'textarea', 'textarea-nic', 'icon'], true)) {
                $rules[$field] = ['required', 'string'];
                continue;
            }

            $rules[$field] = ['required'];
        }

        return $rules;
    }

    protected function buildPayload(Request $request, array $schema, ?Frontend $frontend, string $key, string $type): array
    {
        $data = $frontend && $frontend->data_values ? (array) $frontend->data_values : [];

        foreach ($schema as $field => $definition) {
            if (in_array($field, ['modal', 'seo'], true)) {
                continue;
            }

            if ($field === 'images' && is_array($definition)) {
                foreach ($definition as $imgKey => $imgMeta) {
                    $file = data_get($request->file('image_input'), $imgKey);
                    $oldImage = data_get($frontend?->data_values, $imgKey);

                    if ($file) {
                        try {
                            $data[$imgKey] = fileUploader(
                                $file,
                                'assets/images/frontend/' . $key,
                                $imgMeta['size'] ?? null,
                                $oldImage
                            );
                        } catch (\Exception $exp) {
                            throw new \Exception("Couldn't upload the image");
                        }
                    } elseif ($oldImage) {
                        $data[$imgKey] = $oldImage;
                    }
                }
                continue;
            }

            if ($field === 'select' && is_array($definition)) {
                $selectName = $definition['name'] ?? 'select';
                $data[$selectName] = $request->input($selectName);
                continue;
            }

            if ($definition === 'slug' || $field === 'slug') {
                $data['slug'] = slug($request->input($field));
                continue;
            }

            $data[$field] = $request->input($field);
        }

        return $data;
    }
}

<?php

namespace App\Http\Controllers;
use App\Models\Authors;
use App\Models\Category;
use App\Models\Commenter;
use App\Models\Comment;
use App\Models\Entries;
use App\Models\Status;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class FinalsController extends Controller
{

    public function viewUsers(Request $request){

        $search = $request->input('Filter');
        $statusId = $request->input('Status');

        $add = Authors::withCount('entries')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($statusId, function ($query, $statusId) {
                $query->where('status_id', $statusId);
            })
            ->get();

            $statuses = Status::all();

        return view('finals.authors', compact('add', 'statuses'));
    }

    public function addUser(){
        $statuses = Status::all();

        return view('finals.add', compact('statuses'));
    } 

    public function editUser($id){
        $author = Authors::findOrFail($id);
        $statuses = Status::all();
        
        return view('finals.edituser', compact('author', 'statuses'));
        
    }    

public function updateAuthor(Request $request, $id)
{
    $request->validate([
        'Name'   => 'required|string|max:45',
        'Email'  => 'required|email|max:45',
        'Status' => 'required|integer|exists:statuses,status_id',
    ]);

    DB::table('authors')
        ->where('id', $id)
        ->update([
            'name'       => $request->input('Name'),
            'email'      => $request->input('Email'),
            'status_id'  => $request->input('Status'),
            'updated_at' => now(),
        ]);

    return redirect()->route('view')->with('message', 'Author updated successfully!');
}

    public function view(){
        $add = Authors::with('statuses')->withCount('entries')->get();

        return view('finals.authors', compact('add'));
    }

    public function add(Request $request){

        $name = $request->input('Name');
        $email = $request->input('Email');
        $status = $request->input('Status');

        DB::table('authors')->insert([
            "name"=>$name,
            "email"=>$email,
            "created_at"=>date('Y-m-d H:i:s'),
            "status_id"=>$status
        ]);

        return redirect()->route('view')->with('message', 'Author added successfully!');
    }
    
    public function new(){
        $author = Authors::all();
        $category = Category::all();
        $tags = Tag::all();
        return view('finals.newblog', compact('author', 'category', 'tags'));
    }

    public function newblog(Request $request){
       $authorid = $request->input('Author');
       $categoryid = $request->input('Category');
       $title = $request->input('Title');
       $desc = $request->input('Description');
       $body = $request->input('Body');
       $tags = $request->input('tags', []);

       $blogNo = DB::table('entries')->insertGetId([
        'author'=>$authorid,
        'category'=>$categoryid,
        'title'=>$title,
        'desc'=>$desc,
        'body'=>$body,
        'created_at'=>date('Y-m-d H:i:s')
       ], 'blog_No');

        // dd($tags);
        foreach ($tags as $tagId) {
            DB::table('entry_tags')->insert([
                'blog_No' => $blogNo,
                'tag_id'  => $tagId,
            ]);
        }

       return redirect()->route('blogs');
    }

    public function blog(Request $request)
    {
        $search   = $request->input('search');
        $authorId = $request->input('author');
        $catId    = $request->input('category');
        $tagIds   = array_filter((array) $request->input('tags', []));

        $blog = Entries::with('authorInfo', 'categories', 'tags')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', '%' . $search . '%');
            })
            ->when($authorId, function ($query, $authorId) {
                $query->where('author', $authorId);
            })
            ->when($catId, function ($query, $catId) {
                $query->where('category', $catId);
            })
            ->when(!empty($tagIds), function ($query) use ($tagIds) {
                $query->whereHas('tags', function ($q) use ($tagIds) {
                    $q->whereIn('tags.id', $tagIds);
                });
            })
            ->orderByDesc('created_at')
            ->paginate(6)
            ->withQueryString();

        $authors   = Authors::all();
        $category = Category::all();
        $tags     = Tag::all();

        return view('finals.blogs', compact('blog', 'authors', 'category', 'tags'));
    }    

    public function edit($blog_no)
    {
        $blog = Entries::with('authorInfo', 'categories', 'tags');
        $entry = Entries::with('tags')->where('blog_no', $blog_no)->firstOrFail();
        $author = Authors::all();
        $category = Category::all();
        $tags = Tag::all();

        // Array of tag IDs currently attached to this blog post
        $selectedTags = $entry->tags->pluck('tagid')->map(fn ($id) => (string) $id)->toArray();

        return view('finals.editblog', compact('entry', 'author', 'category', 'tags', 'selectedTags', 'blog'));
    }

    public function update(Request $request, $blog_no)
    {
        $authorid   = $request->input('Author');
        $categoryid = $request->input('Category');
        $title      = $request->input('Title');
        $desc       = $request->input('Description');
        $body       = $request->input('Body');
        $tags       = array_filter((array) $request->input('tags', []));

        DB::table('entries')
            ->where('blog_no', $blog_no)
            ->update([
                'author'   => $authorid,
                'category' => $categoryid,
                'title'    => $title,
                'desc'     => $desc,
                'body'     => $body,
            ]);

        // Refresh pivot rows for this blog_no
        DB::table('entry_tags')->where('blog_no', $blog_no)->delete();

        foreach ($tags as $tagId) {
            DB::table('entry_tags')->insert([
                'blog_no' => $blog_no,
                'tag_id'  => $tagId,
            ]);
        }

        return redirect()->route('blogs');
    }



    public function trash()
    {
        $authors = Authors::onlyTrashed()
            ->whereNull('purged_at')
            ->latest('deleted_at')
            ->get();

        $entries = Entries::onlyTrashed()
            ->whereNull('purged_at')
            ->with('authorInfo')
            ->latest('deleted_at')
            ->get();

        return view('finals.trash', compact('authors', 'entries'));
    }

    public function deleteAuthor($id){
        $authors = Authors::findOrFail($id);
        $authors->delete();

        return redirect()->route('view')->with('success', "{$authors->name} moved to Trash.");
    }

    public function deleteBlog($id){
        $entry = Entries::findOrFail($id);
        $entry->delete();

        return redirect()->route('blogs')->with('success', "{$entry->title} moved to Trash.");
    }

    public function restore(string $type, $id)
    {
        $item = $this->findTrashed($type, $id);

        // A blog can't come back while its author is still in Trash
        if ($type === 'blogs' && $item->authorInfo()->onlyTrashed()->exists()) {
            return back()->with('error', 'Restore the author first.');
        }

        $item->restore();
        return redirect()->route('trash')->with('success', $this->label($type, $item) . ' restored.');
    }

    private function findTrashed(string $type, $id)
    {
        return match ($type) {
            'users'   => Authors::onlyTrashed()->findOrFail($id),
            'blogs'   => Entries::onlyTrashed()->findOrFail($id),
            default   => abort(404),
        };
    }

    private function label(string $type, $item): string
    {
        return match ($type) {
            'users' => $item->name,
            'blogs' => $item->title,
            default => 'Item',
        };
    }

    public function forceDelete(string $type, $id)
    {
        $item  = $this->findTrashed($type, $id);
        $label = $this->label($type, $item);

        $item->purged_at = now();
        $item->save();

        return redirect()->route('trash')->with('success', "{$label} deleted from Trash.");
    }
    
    public function show($blog_no)
    {
        $entry = Entries::with(['authorInfo', 'categories', 'tags', 'comments'])
            ->where('blog_no', $blog_no)
            ->firstOrFail();

        $commenters = Commenter::orderBy('commenters_name')->get();

        return view('finals.blogdetails', compact('entry', 'commenters'));
    }

    public function storeComment(Request $request, $blog_no)
    {
        Entries::where('blog_no', $blog_no)->firstOrFail();

        $request->validate([
            'commenter_id' => 'required|integer|exists:commenters,commenters_id',
            'comment_body' => 'required|string|max:2000',
        ]);

        Comment::create([
            'commenter_id' => $request->input('commenter_id'),
            'blog_no'      => $blog_no,
            'comment_body' => $request->input('comment_body'),
        ]);

        return redirect()
            ->route('blogs.show', $blog_no)
            ->with('success', 'Comment posted!');
    }

}


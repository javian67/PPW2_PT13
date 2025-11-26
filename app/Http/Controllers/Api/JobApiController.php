<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobApiController extends Controller
{
/**
 * @OA\Get(
 *     path="/api/jobs",
 *     summary="Get all job listings (with search, filter, & pagination)",
 *     tags={"Jobs"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="keyword",
 *         in="query",
 *         @OA\Schema(type="string", description="Search by title, company, or location.")
 *     ),
 *     @OA\Parameter(
 *         name="company",
 *         in="query",
 *         @OA\Schema(type="string", description="Filter by company name.")
 *     ),
 *     @OA\Parameter(
 *         name="location",
 *         in="query",
 *         @OA\Schema(type="string", description="Filter by location.")
 *     ),
 *     @OA\Parameter(
 *         name="page",
 *         in="query",
 *         @OA\Schema(type="integer", default=1)
 *     ),
 *     @OA\Parameter(
 *         name="per_page",
 *         in="query",
 *         @OA\Schema(type="integer", default=10)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of jobs",
 *         @OA\JsonContent(type="object")
 *     )
 * )
 */

    public function index (Request $req)
    {
        // optional search & pagination
        $q = Job::query();

        if ($req->filled('keyword')) {
            $kw = $req->keyword;
            $q->where(function($s) use ($kw) {
                $s->where('title', 'like', "%$kw%")
                  ->orWhere('company', 'like', "%$kw%")
                  ->orWhere('location', 'like', "%$kw%");
            });
        }

        $jobs = $q->orderBy('created_at', 'desc')->paginate($req->get('per_page', 10));

        return response()->json($jobs);
    }

    public function show (Job $job)
    {
        return response()->json($job);
    }

    public function store (Request $req)
    {
        // cek role admin
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $req->validate([
            'title' => 'required',
            'description' => 'required',
            'location' => 'required',
            'company' => 'required',
            'salary' => 'nullable|integer',
        ]);
        
        $job = Job::create($data);
        return response()->json(['message' => 'Created', 'job'=>$job], 201);
    }

    public function update (Request $req, Job $job)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $req->validate([
            'title' => 'sometimes|required',
            'description' => 'sometimes|required',
            'location' => 'sometimes|required',
            'company' => 'sometimes|required',
            'salary' => 'nullable|integer',
        ]);
        
        $job->update($data);
        return response()->json(['message' => 'Updated', 'job'=>$job]);
    }

    public function destroy (Request $req, Job $job)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $job->delete();
        return response()->json(['message'=>'Deleted']);
    }
    // ... di dalam class JobApiController ...

    // Tambahkan ini, untuk route publik tanpa token
    public function publicIndex (Request $req)
    {
        // Logika sama dengan index, tanpa otorisasi
        $q = Job::query();

        if ($req->filled('keyword')) {
            $kw = $req->keyword;
            $q->where(function($s) use ($kw) {
                $s->where('title', 'like', "%$kw%")
                  ->orWhere('company', 'like', "%$kw%")
                  ->orWhere('location', 'like', "%$kw%");
            });
        }
        
        if ($req->filled('company')) {
            $q->where('company', $req->company);
        }

        if ($req->filled('location')) {
            $q->where('location', $req->location);
        }

        $perPage = $req->get('per_page', 10);
        $jobs = $q->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json($jobs);
    }

}
<?php

namespace App\Repositories;

use App\Http\Requests\FaqsRequest;
use App\Models\Faqs;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FaqsRepository
{
    public function all(): \Illuminate\Pagination\LengthAwarePaginator
    {
        try {
            return Faqs::getRecords();
        } catch (QueryException $e) {
            Log::error('Database error while retrieving faqs', ['error' => $e->getMessage()]);
            throw new \Exception('Database error occurred while retrieving faqs data.', 0, $e);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve faqs', ['error' => $e->getMessage()]);
            throw new \Exception('Error retrieving faqs data.', 0, $e);
        }
    }

    public function store(FaqsRequest $request): Faqs
    {
        return DB::transaction(function () use ($request) {
            try {
                $data = $request->validated();
                return Faqs::create($data);
            } catch (QueryException $e) {
                Log::error('Database error while creating faqs', [
                    'error' => $e->getMessage(),
                    'data' => $request->except('image')
                ]);
                throw new \Exception('Failed to store faqs.', 500, $e);
            }
        });
    }


    public function update(Faqs $faqs, FaqsRequest $request): Faqs
        {
            return DB::transaction(function () use ($faqs, $request) {
                try {
                    $data = $request->validated();
                    $faqs->update($data);
                    return $faqs->refresh();
                } catch (QueryException $e) {
                    Log::error('Database error while updating faqs', [
                        'error' => $e->getMessage(),
                        'faqs_id' => $faqs->id
                    ]);
                    throw new \Exception('Database error occurred while updating faqs data.', 0, $e);
                } catch (\Exception $e) {
                    Log::error('Failed to update faqs', ['error' => $e->getMessage(), 'faqs_id' => $faqs->id]);
                    throw new \Exception('Error updating faqs data.', 0, $e);
                }
            });
        }



    public function delete(Faqs $faqs): void
    {
        DB::transaction(function () use ($faqs) {
            try {
                $faqs->delete();
            } catch (\Exception $e) {
                Log::error('Failed to delete faqs', ['error' => $e->getMessage(), 'faqs_id' => $faqs->id]);
                throw new \Exception('Error deleting faqs data.', 0, $e);
            }
        });
    }

    public function find(int $id): Faqs
    {
        try {
            return Faqs::findOrFail($id);
        } catch (QueryException $e) {
            Log::error('Database error while finding faqs', ['faqs_id' => $id, 'error' => $e->getMessage()]);
            throw new \Exception('Failed to find faqs with ID ' . $id, 500, $e);
        }
    }
}
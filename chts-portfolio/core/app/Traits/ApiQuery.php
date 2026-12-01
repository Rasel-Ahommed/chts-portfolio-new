<?php
namespace App\Traits;

trait ApiQuery
{
    public function scopeApiQuery($query)
    {
        $request = request();
        if ($request->take) {
            return $query->limit($request->take)->get();
        }
        if ($request->order_by) {
            $query->orderBy('id', $request->order_by);
        } else {
            $query->orderBy('id', 'desc');
        }
        if ($request->calc) {
            $calc = explode(':', $request->calc);
            if ($calc[0] == 'sum') {
                $calculation = $query->sum($calc[1]);
            } else {
                $calculation = $query->count();
            }
            return $calculation;
        }
        if ($request->pagination) {
            return $query->paginate(getPaginate($request->pagination));
        }
        return $query->paginate(getPaginate());
    }

    public function scopeSearchable($query, $columns = [])
    {
        $search = request('search');
        if (!$search) {
            return $query;
        }
        return $query->where(function ($q) use ($columns, $search) {
            foreach ($columns as $column) {
                if (str_contains($column, ':')) {
                    [$relation, $relationColumn] = explode(':', $column);
                    $q->orWhereHas($relation, function ($relationQuery) use ($relationColumn, $search) {
                        $relationQuery->where($relationColumn, 'like', '%' . $search . '%');
                    });
                } else {
                    $q->orWhere($column, 'like', '%' . $search . '%');
                }
            }
        });
    }

    public function scopeDateFilter($query)
    {
        $request = request();
        if ($request->date) {
            $date = explode(' - ', $request->date);
            if (count($date) == 2) {
                $query->whereDate('created_at', '>=', $date[0])->whereDate('created_at', '<=', $date[1]);
            }
        }
        return $query;
    }
}

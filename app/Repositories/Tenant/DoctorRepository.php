<?php

namespace App\Repositories\Tenant;

use App\Models\Tenant\Doctor;
use App\Models\Tenant\Profile;
use App\Models\Tenant\Role;
use App\Models\UserTenant;
use App\Repositories\DoctorRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\Permission\PermissionRegistrar;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class DoctorRepository implements DoctorRepositoryInterface
{
    public function getDataTable()
    {
        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            $term = strtolower(trim((string) $value));
            $query->where(function ($query) use ($term, $value) {
                $query->whereHas('profile', function ($pq) use ($term) {
                    $pq->where(DB::raw('LOWER(firstname)'), 'LIKE', "%{$term}%")
                        ->orWhere(DB::raw('LOWER(lastname)'), 'LIKE', "%{$term}%")
                        ->orWhere(DB::raw("LOWER(CONCAT(firstname, ' ', lastname))"), 'LIKE', "%{$term}%")
                        ->orWhere(DB::raw('LOWER(gender)'), 'LIKE', "%{$term}%")
                        ->orWhere(DB::raw('LOWER(primary_mobile)'), 'LIKE', "%{$term}%");
                })->orWhereHas('user', function ($uq) use ($term) {
                    $uq->where(DB::raw('LOWER(users.email)'), 'LIKE', "%{$term}%")
                        ->orWhere(DB::raw('LOWER(users.name)'), 'LIKE', "%{$term}%")
                        ->orWhereHas('profile', function ($pq) use ($term) {
                            $pq->where(DB::raw('LOWER(firstname)'), 'LIKE', "%{$term}%")
                                ->orWhere(DB::raw('LOWER(lastname)'), 'LIKE', "%{$term}%")
                                ->orWhere(DB::raw("LOWER(CONCAT(firstname, ' ', lastname))"), 'LIKE', "%{$term}%")
                                ->orWhere(DB::raw('LOWER(gender)'), 'LIKE', "%{$term}%")
                                ->orWhere(DB::raw('LOWER(primary_mobile)'), 'LIKE', "%{$term}%");
                        });
                });

                if (is_numeric($value)) {
                    $query->orWhere('doctors.id', (int) $value);
                }
            });
        });

        $doctorMorphType = (new Doctor())->getMorphClass();
        $userMorphType = (new UserTenant())->getMorphClass();

        $doctors = QueryBuilder::for(Doctor::query()->with(['user.profile', 'profile']))
            ->defaultSort('-id')
            ->allowedSorts([
                'id',
                AllowedSort::callback('fullname', function ($query, $descending) use ($doctorMorphType, $userMorphType) {
                    $direction = $descending ? 'DESC' : 'ASC';
                    $query->leftJoin('profiles as dp', function ($join) use ($doctorMorphType) {
                            $join->on('dp.profileable_id', '=', 'doctors.id')
                                ->where('dp.profileable_type', '=', $doctorMorphType);
                        })
                        ->leftJoin('profiles as up', function ($join) use ($userMorphType) {
                            $join->on('up.profileable_id', '=', 'doctors.user_id')
                                ->where('up.profileable_type', '=', $userMorphType);
                        })
                        ->orderBy(DB::raw("CONCAT(COALESCE(up.firstname, dp.firstname, ''), ' ', COALESCE(up.lastname, dp.lastname, ''))"), $direction)
                        ->select('doctors.*');
                }),
                AllowedSort::callback('email', function ($query, $descending) {
                    $direction = $descending ? 'DESC' : 'ASC';
                    $query->leftJoin('users', 'doctors.user_id', '=', 'users.id')
                        ->orderBy('users.email', $direction)
                        ->select('doctors.*');
                }),
                AllowedSort::callback('gender', function ($query, $descending) use ($doctorMorphType, $userMorphType) {
                    $direction = $descending ? 'DESC' : 'ASC';
                    $query->leftJoin('profiles as dp', function ($join) use ($doctorMorphType) {
                            $join->on('dp.profileable_id', '=', 'doctors.id')
                                ->where('dp.profileable_type', '=', $doctorMorphType);
                        })
                        ->leftJoin('profiles as up', function ($join) use ($userMorphType) {
                            $join->on('up.profileable_id', '=', 'doctors.user_id')
                                ->where('up.profileable_type', '=', $userMorphType);
                        })
                        ->orderBy(DB::raw("COALESCE(up.gender, dp.gender)"), $direction)
                        ->select('doctors.*');
                }),
            ])
            ->allowedFilters([
                AllowedFilter::callback('id', function ($query, $value) {
                    if (is_numeric($value)) {
                        $query->where('doctors.id', (int) $value);
                    }
                }),
                AllowedFilter::callback('fullname', function ($query, $value) {
                    $term = strtolower(trim((string) $value));
                    $query->where(function ($outer) use ($term) {
                        $outer->whereHas('profile', function ($q) use ($term) {
                            $q->where(DB::raw('LOWER(firstname)'), 'LIKE', "%{$term}%")
                                ->orWhere(DB::raw('LOWER(lastname)'), 'LIKE', "%{$term}%")
                                ->orWhere(DB::raw("LOWER(CONCAT(firstname, ' ', lastname))"), 'LIKE', "%{$term}%");
                        })->orWhereHas('user.profile', function ($q) use ($term) {
                            $q->where(DB::raw('LOWER(firstname)'), 'LIKE', "%{$term}%")
                                ->orWhere(DB::raw('LOWER(lastname)'), 'LIKE', "%{$term}%")
                                ->orWhere(DB::raw("LOWER(CONCAT(firstname, ' ', lastname))"), 'LIKE', "%{$term}%");
                        });
                    });
                }),
                AllowedFilter::callback('email', function ($query, $value) {
                    $term = strtolower(trim((string) $value));
                    $query->whereHas('user', function ($q) use ($term) {
                        $q->where(DB::raw('LOWER(email)'), 'LIKE', "%{$term}%");
                    });
                }),
                AllowedFilter::callback('gender', function ($query, $value) {
                    $term = strtolower(trim((string) $value));
                    $query->where(function ($outer) use ($term) {
                        $outer->whereHas('profile', function ($q) use ($term) {
                            $q->where(DB::raw('LOWER(gender)'), 'LIKE', "%{$term}%");
                        })->orWhereHas('user.profile', function ($q) use ($term) {
                            $q->where(DB::raw('LOWER(gender)'), 'LIKE', "%{$term}%");
                        });
                    });
                }),
                $globalSearch,
            ])
            ->paginate()
            ->withQueryString();

        return $doctors;
    }

    public function columnsDataTable(InertiaTable $table): void
    {
        $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
        $table->withGlobalSearch();
        $table->column(key: 'actions', label: 'Action');
        $table->column(key: 'id', label: 'ID', sortable: true);
        $table->column(key: 'avatar', label: 'Avatar');
        $table->column(key: 'fullname', label: 'Fullname', sortable: true, searchable: true);
        $table->column(key: 'email', label: 'Email', sortable: true, searchable: true);
        $table->column(key: 'gender', label: 'Gender', sortable: true, searchable: true);
    }

    public function find(int $id): ?Doctor
    {
        return Doctor::with(['user.profile', 'profile'])->find($id);
    }

    public function findWithRelations(int $id): ?Doctor
    {
        return $this->find($id);
    }

    public function createDoctor(array $data, ?UploadedFile $avatar = null): Doctor
    {
        return DB::transaction(function () use ($data, $avatar) {
            $username = trim($data['username'] ?? '');

            // Fallback email if empty (since users.email cannot be null in database)
            $email = !empty($data['email']) ? trim($data['email']) : (Str::slug($username, '') . '@doctor.local');

            // Find or create Doctor role for tenant guard
            $doctorRole = Role::firstOrNew([
                'name' => 'Doctor',
            ]);

            if (empty($doctorRole->guard_name)) {
                $doctorRole->guard_name = 'tenant';
                $doctorRole->save();
            }

            // Create UserTenant
            $user = UserTenant::create([
                'name' => $data['firstname'] ?? '' .''.$data['lastname'] ?? '',
                'username' => $username,
                'email' => $email,
                'password' => Hash::make($data['password'] ?? 'password123'),
                'active' => true,
                'level_access' => null,
                'is_super_admin' => false,
            ]);

            // Assign role
            $user->syncRoles([$doctorRole]);
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            // Create Doctor record
            $doctor = Doctor::create([
                'user_id' => $user->id,
                'hospital_id' => $user->hospital_id ?? 1,
            ]);

            // Create User Profile
            $profile = $user->profile()->create([
                'firstname' => $data['firstname'] ?? '',
                'lastname' => $data['lastname'] ?? '',
                'gender' => $this->normalizeGender($data['gender'] ?? 'F'),
                'date_of_birth' => !empty($data['date_of_birth']) ? $data['date_of_birth'] : null,
                'primary_mobile' => $data['primary_mobile'] ?? null,
                'secondary_mobile' => $data['secondary_mobile'] ?? null,
                'description' => $data['description'] ?? null,
                'avatar' => null,
                'is_completed' => true,
                'is_publish' => true,
            ]);

            // Store avatar if provided using Spatie MediaLibrary
            if ($avatar && $avatar->isValid()) {
                $fileName    = $avatar->getClientOriginalName();
                $extension   = explode('.', $fileName);
                $extension   = strtolower(end($extension));
                $newFileName = md5(date('YmdHis') . $fileName) . '.' . $extension;

                $profile->addMedia($avatar)->usingFileName($newFileName)->toMediaCollection('avatar', 'public');
                $profile->updateQuietly(['avatar' => $newFileName]);
            }

            return $doctor->load(['user.profile']);
        });
    }

    public function updateDoctor(Doctor $doctor, array $data, ?UploadedFile $avatar = null): Doctor
    {
        return DB::transaction(function () use ($doctor, $data, $avatar) {
            $user = $doctor->user;

            if ($user) {
                $userUpdates = [];
                if (isset($data['username'])) {
                    $userUpdates['username'] = trim($data['username']);
                }
                if (!empty($data['email'])) {
                    $userUpdates['email'] = trim($data['email']);
                }
                if (!empty($data['password'])) {
                    $userUpdates['password'] = Hash::make($data['password']);
                }
                if (!empty($userUpdates)) {
                    $user->update($userUpdates);
                }
            }

            // Profile update
            $profile = $doctor->profile ?? $user?->profile;
            $removeAvatar = !empty($data['remove_avatar']);

            $profileData = [
                'firstname' => $data['firstname'] ?? ($profile?->firstname ?? ''),
                'lastname' => $data['lastname'] ?? ($profile?->lastname ?? ''),
                'gender' => $this->normalizeGender($data['gender'] ?? ($profile?->gender ?? 'F')),
                'date_of_birth' => !empty($data['date_of_birth']) ? $data['date_of_birth'] : null,
                'primary_mobile' => $data['primary_mobile'] ?? null,
                'secondary_mobile' => $data['secondary_mobile'] ?? null,
                'description' => $data['description'] ?? null,
            ];

            if ($profile) {
                $profile->update($profileData);
            } elseif ($user) {
                $profile = $user->profile()->create(array_merge($profileData, ['is_completed' => true, 'is_publish' => true]));
            } else {
                $profile = $doctor->profile()->create(array_merge($profileData, ['is_completed' => true, 'is_publish' => true]));
            }

            // Handle avatar using Spatie MediaLibrary
            if ($profile) {
                if ($removeAvatar) {
                    $profile->clearMediaCollection('avatar');
                    if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
                        Storage::disk('public')->delete($profile->avatar);
                    }
                    $profile->updateQuietly(['avatar' => null]);
                } elseif ($avatar && $avatar->isValid()) {
                    $profile->clearMediaCollection('avatar');
                    if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
                        Storage::disk('public')->delete($profile->avatar);
                    }

                    $fileName    = $avatar->getClientOriginalName();
                    $extension   = explode('.', $fileName);
                    $extension   = strtolower(end($extension));
                    $newFileName = md5(date('YmdHis') . $fileName) . '.' . $extension;

                    $profile->addMedia($avatar)->usingFileName($newFileName)->toMediaCollection('avatar', 'public');
                    $profile->updateQuietly(['avatar' => $newFileName]);
                }
            }

            return $doctor->load(['user.profile', 'profile']);
        });
    }

    public function deleteDoctor(Doctor $doctor): bool
    {
        return DB::transaction(function () use ($doctor) {
            $user = $doctor->user;

            $profile = $doctor->profile ?? $user?->profile;
            if ($profile) {
                $profile->clearMediaCollection('avatar');
                if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
                    Storage::disk('public')->delete($profile->avatar);
                }
                $profile->delete();
            }

            $doctor->delete();

            if ($user) {
                $user->roles()->detach();
                $user->delete();
            }

            return true;
        });
    }

    protected function normalizeGender(?string $gender): string
    {
        if (empty($gender)) {
            return 'F';
        }

        $first = strtoupper(substr(trim($gender), 0, 1));
        return $first === 'M' ? 'M' : 'F';
    }
}

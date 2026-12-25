<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Collection;

class AcademicScope
{
    public static function teacherIdFor(User $user): ?int
    {
        if ($user->role !== UserRole::Teacher->value) {
            return null;
        }

        $teacherId = Teacher::where('user_id', $user->id)->value('id');

        return $teacherId ? (int) $teacherId : null;
    }

    public static function studentFor(User $user): ?Student
    {
        return $user->role === UserRole::Student->value
            ? Student::where('user_id', $user->id)->first()
            : null;
    }

    public static function assignmentsFor(User $user): Collection
    {
        $teacherId = self::teacherIdFor($user);

        if (! $teacherId) {
            return collect();
        }

        return Schedule::where('teacher_id', $teacherId)
            ->get(['class_id', 'subject_id'])
            ->unique(fn (Schedule $schedule) => $schedule->class_id.':'.$schedule->subject_id)
            ->values();
    }

    public static function classIdsFor(User $user): ?Collection
    {
        if ($user->role === UserRole::Admin->value) {
            return null;
        }

        if ($user->role === UserRole::Student->value) {
            $classId = self::studentFor($user)?->class_id;

            return $classId ? collect([(int) $classId]) : collect();
        }

        return self::assignmentsFor($user)
            ->pluck('class_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
    }

    public static function subjectIdsFor(User $user): ?Collection
    {
        if ($user->role === UserRole::Admin->value) {
            return null;
        }

        if ($user->role === UserRole::Student->value) {
            $classId = self::studentFor($user)?->class_id;

            return $classId
                ? Schedule::where('class_id', $classId)->distinct()->pluck('subject_id')
                : collect();
        }

        return self::assignmentsFor($user)
            ->pluck('subject_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
    }

    public static function teacherHasAssignment(User $user, int $classId, ?int $subjectId = null): bool
    {
        $teacherId = self::teacherIdFor($user);

        return $teacherId !== null
            && Schedule::where('teacher_id', $teacherId)
                ->where('class_id', $classId)
                ->when($subjectId !== null, fn ($query) => $query->where('subject_id', $subjectId))
                ->exists();
    }

    public static function canViewStudent(User $user, Student $student): bool
    {
        return match ($user->role) {
            UserRole::Admin->value => true,
            UserRole::Student->value => (int) $student->user_id === (int) $user->id,
            UserRole::Teacher->value => self::teacherHasAssignment($user, (int) $student->class_id),
            default => false,
        };
    }

    public static function canViewClass(User $user, int $classId): bool
    {
        return match ($user->role) {
            UserRole::Admin->value => true,
            UserRole::Student->value => (int) (self::studentFor($user)?->class_id ?? 0) === $classId,
            UserRole::Teacher->value => self::teacherHasAssignment($user, $classId),
            default => false,
        };
    }

    public static function canViewSubject(User $user, Subject $subject): bool
    {
        if ($user->role === UserRole::Admin->value) {
            return true;
        }

        if ($user->role === UserRole::Teacher->value) {
            return self::assignmentsFor($user)->contains(
                fn (Schedule $schedule) => (int) $schedule->subject_id === (int) $subject->id
            );
        }

        if ($user->role === UserRole::Student->value) {
            $classId = self::studentFor($user)?->class_id;

            return $classId !== null
                && Schedule::where('class_id', $classId)
                    ->where('subject_id', $subject->id)
                    ->exists();
        }

        return false;
    }

    public static function canViewTeacher(User $user, Teacher $teacher): bool
    {
        if ($user->role === UserRole::Admin->value) {
            return true;
        }

        if ($user->role === UserRole::Teacher->value) {
            return (int) $teacher->user_id === (int) $user->id;
        }

        if ($user->role === UserRole::Student->value) {
            $classId = self::studentFor($user)?->class_id;

            return $classId !== null
                && Schedule::where('class_id', $classId)
                    ->where('teacher_id', $teacher->id)
                    ->exists();
        }

        return false;
    }
}

export type Level = 'primary' | 'secondary';

export type SubjectColor =
    | 'blue'
    | 'turquoise'
    | 'teal'
    | 'graphite'
    | 'navy'
    | 'brown';

export type GradeLevelOption = { id: number; name: string; level: Level };

export type TeacherOption = { id: number; name: string; is_active: boolean };

export type CourseFormData = {
    grade_level_id: number;
    parallel: string;
    capacity: number | null;
    homeroom_teacher_id: number | null;
};

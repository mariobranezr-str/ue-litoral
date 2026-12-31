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

export type CourseOption = {
    id: number;
    name: string;
    /** Nulo cuando el curso no tiene cupo definido. */
    available: number | null;
};

export type EnrollmentStatus = 'active' | 'withdrawn' | 'transferred';

export type EnrollmentSummary = {
    id: number;
    user_id: number;
    name: string;
    course: string;
    enrolled_on: string;
    status: EnrollmentStatus;
    credentials_delivered: boolean;
};

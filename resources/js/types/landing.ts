export type School = {
    name: string;
    motto: string;
    founded_year: number;
    address: string;
    phone: string;
    contact_email: string;
};

/** Sin gestión activa, estudiantes y cursos llegan en null. */
export type Figures = {
    students: number | null;
    teachers: number;
    courses: number | null;
    years: number;
};

export type NewsItem = {
    id: number;
    title: string;
    excerpt: string;
    date: string | null;
};

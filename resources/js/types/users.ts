import type { Role } from '@/types/auth';

export type AccountStatus = 'active' | 'pending' | 'inactive';

export type AccountSummary = {
    id: number;
    name: string;
    username: string;
    role: Role;
    code: string | null;
    status: AccountStatus;
};

export type Account = AccountSummary & {
    email: string | null;
    last_login: string | null;
    birth_date: string | null;
    guardian_name: string | null;
    guardian_phone: string | null;
    hired_on: string | null;
};

export type Credentials = {
    name: string;
    username: string;
    password: string;
};

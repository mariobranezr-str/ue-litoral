export type User = {
    id: number;
    name: string;
    username: string;
    email: string | null;
    avatar?: string;
};

export type Role = 'superadmin' | 'administrator' | 'teacher' | 'student';

export type Auth = {
    user: User;
    role: Role | null;
};

export type Passkey = {
    id: number;
    name: string;
    authenticator: string | null;
    created_at_diff: string;
    last_used_at_diff: string | null;
};

export type TwoFactorSetupData = {
    svg: string;
    url: string;
};

export type TwoFactorSecretKey = {
    secretKey: string;
};

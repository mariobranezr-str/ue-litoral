import type { SVGAttributes } from 'react';
import { useTranslations } from '@/hooks/use-translations';

export default function SchoolCrest(props: SVGAttributes<SVGElement>) {
    const { t } = useTranslations();

    return (
        <svg
            viewBox="0 0 64 64"
            role="img"
            aria-label={t('school.crest')}
            fill="none"
            strokeLinecap="round"
            {...props}
        >
            <path
                d="M32 3L57 11V30C57 46 46 56 32 61C18 56 7 46 7 30V11Z"
                fill="#1F5BD8"
                stroke="#8FF3F4"
                strokeWidth="2"
            />
            <circle
                cx="32"
                cy="14"
                r="3.5"
                stroke="#FFFFFF"
                strokeWidth="2.5"
            />
            <path
                d="M32 17.5V41M25 23H39M21 32C21 39 26 42 32 42C38 42 43 39 43 32"
                stroke="#FFFFFF"
                strokeWidth="2.5"
            />
            <path
                d="M15 47Q19.5 44 24 47T33 47T42 47T50 47M19 53Q23 50 27 53T35 53T45 53"
                stroke="#1BC5C9"
                strokeWidth="2.5"
            />
        </svg>
    );
}

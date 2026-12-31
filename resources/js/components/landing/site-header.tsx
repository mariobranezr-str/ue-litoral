import { Menu, X } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import EnterLink from '@/components/landing/enter-link';
import SchoolCrest from '@/components/school-crest';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';

const sections = [
    ['#nosotros', 'landing.nav.about'],
    ['#instalaciones', 'landing.nav.school'],
    ['#niveles', 'landing.nav.levels'],
    ['#vida', 'landing.nav.life'],
    ['#plataforma', 'landing.nav.platform'],
    ['#noticias', 'landing.nav.news'],
    ['#contacto', 'landing.nav.contact'],
] as const;

export default function SiteHeader({ name }: { name: string }) {
    const { t } = useTranslations();
    const [open, setOpen] = useState(false);
    const [scrolled, setScrolled] = useState(false);
    const toggle = useRef<HTMLButtonElement>(null);

    useEffect(() => {
        const onScroll = () => setScrolled(window.scrollY > 40);

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    useEffect(() => {
        if (!open) {
            return;
        }

        const onKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape') {
                setOpen(false);
                toggle.current?.focus();
            }
        };

        window.addEventListener('keydown', onKeyDown);

        return () => window.removeEventListener('keydown', onKeyDown);
    }, [open]);

    return (
        <header
            className={cn(
                'fixed inset-x-0 top-0 z-50 border-b border-white/8 px-4 text-white backdrop-blur-lg transition-colors sm:px-6',
                // Sobre las secciones claras el vidrio se oscurece: con el 55 % el texto no se lee.
                open || scrolled ? 'bg-navy/88' : 'bg-navy/55',
            )}
        >
            <div className="mx-auto flex max-w-[1240px] items-center justify-between gap-4 py-3 min-[1120px]:py-4">
                <a
                    href="#inicio"
                    className="flex items-center gap-3 rounded-md outline-none focus-visible:ring-[3px] focus-visible:ring-white"
                >
                    <SchoolCrest className="size-11 min-[1120px]:size-13" />
                    <span className="flex flex-col gap-0.5 whitespace-nowrap max-[359px]:hidden">
                        <span className="font-heading text-lg leading-tight font-bold">
                            {name}
                        </span>
                        <span className="text-[13px] leading-tight text-[#C3D0DD]">
                            {t('landing.place')}
                        </span>
                    </span>
                </a>

                <div className="flex items-center gap-2">
                    <nav
                        id="site-menu"
                        aria-label={t('landing.nav.label')}
                        className={cn(
                            'min-[1120px]:static min-[1120px]:flex min-[1120px]:w-auto min-[1120px]:border-0 min-[1120px]:bg-transparent min-[1120px]:p-0',
                            open
                                ? 'absolute inset-x-0 top-full flex max-h-[calc(100svh-100%)] flex-col overflow-y-auto border-t border-white/8 bg-navy px-4 py-3 min-[1120px]:flex-row min-[1120px]:overflow-visible'
                                : 'hidden',
                        )}
                    >
                        {sections.map(([href, label]) => (
                            <a
                                key={href}
                                href={href}
                                onClick={() => setOpen(false)}
                                className="flex min-h-11 items-center rounded-md px-3.5 text-[15px] text-[#D6E0EA] outline-none hover:text-white focus-visible:ring-[3px] focus-visible:ring-white"
                            >
                                {t(label)}
                            </a>
                        ))}
                    </nav>

                    <EnterLink
                        label={t('home.login')}
                        className="rounded-full bg-turquoise px-5 text-[15px] text-navy hover:bg-turquoise-light"
                    />

                    <button
                        ref={toggle}
                        type="button"
                        aria-expanded={open}
                        aria-controls="site-menu"
                        aria-label={t(
                            open ? 'landing.nav.close' : 'landing.nav.open',
                        )}
                        onClick={() => setOpen(!open)}
                        className="flex size-11 items-center justify-center rounded-md outline-none focus-visible:ring-[3px] focus-visible:ring-white min-[1120px]:hidden"
                    >
                        {open ? <X /> : <Menu />}
                    </button>
                </div>
            </div>
        </header>
    );
}

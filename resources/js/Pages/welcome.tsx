import { Head } from '@inertiajs/react';
import About from '@/components/landing/about';
import Contact from '@/components/landing/contact';
import FiguresStrip from '@/components/landing/figures-strip';
import Hero from '@/components/landing/hero';
import Levels from '@/components/landing/levels';
import News from '@/components/landing/news';
import Platform from '@/components/landing/platform';
import SchoolLife from '@/components/landing/school-life';
import SiteHeader from '@/components/landing/site-header';
import StudentLife from '@/components/landing/student-life';
import { useTranslations } from '@/hooks/use-translations';
import type { Figures, NewsItem, School } from '@/types';

type Props = {
    school: School;
    year: number;
    figures: Figures;
    news: NewsItem[];
};

/** Landing pública (brief §11). El orden de las secciones es el del diseño aprobado. */
export default function Welcome({ school, year, figures, news }: Props) {
    const { t } = useTranslations();

    return (
        <div data-landing>
            <Head title={t('landing.title')}>
                <meta name="description" content={t('landing.description')} />
            </Head>

            <a
                href="#contenido"
                className="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-60 focus:rounded-md focus:bg-white focus:px-4 focus:py-3 focus:font-semibold"
            >
                {t('landing.skip')}
            </a>
            <SiteHeader name={school.name} />

            <main id="contenido">
                <Hero school={school} />
                <About school={school} />
                <SchoolLife />
                <FiguresStrip figures={figures} />
                <Levels />
                <StudentLife />
                <Platform />
                <News news={news} />
            </main>

            <Contact school={school} year={year} />
        </div>
    );
}

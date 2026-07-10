import { useEffect, useMemo, useState } from 'react';
import { createRoot } from 'react-dom/client';

type Spot = {
    id: number;
    name: string;
    address: string | null;
    imageUrl: string | null;
    detailUrl: string;
    genre: string | null;
    menuItems: string[];
    availableTimes: string[];
    tags: string[];
    rating: number | null;
    reviewCount: number;
    favoritesCount: number;
};

type QuickLink = {
    label: string;
    href: string;
    note: string;
};

type HomePageProps = {
    spots: Spot[];
    heroImages: string[];
    routes: {
        search: string;
        all: string;
        popular: string;
        create: string;
    };
    quickLinks: QuickLink[];
};

const ratingText = (rating: number | null) => (rating === null ? '-' : rating.toFixed(1));

function Hero({ heroImages, routes }: Pick<HomePageProps, 'heroImages' | 'routes'>) {
    const [activeImage, setActiveImage] = useState(0);

    useEffect(() => {
        if (heroImages.length <= 1) return;

        const timer = window.setInterval(() => {
            setActiveImage((current) => (current + 1) % heroImages.length);
        }, 6200);

        return () => window.clearInterval(timer);
    }, [heroImages.length]);

    return (
        <section className="relative isolate overflow-hidden bg-[#eadfc8]">
            <div className="absolute inset-0">
                {heroImages.map((image, index) => (
                    <img
                        key={image}
                        src={image}
                        alt="親子で食事を楽しめる店内イメージ"
                        className={`absolute inset-0 h-full w-full object-cover transition duration-1000 ${
                            index === activeImage ? 'opacity-100 scale-100' : 'opacity-0 scale-105'
                        }`}
                    />
                ))}
                <div className="absolute inset-0 bg-[linear-gradient(100deg,rgba(45,35,24,.78),rgba(74,60,49,.40)_45%,rgba(255,246,230,.16))]" />
            </div>

            <div className="relative mx-auto flex min-h-[620px] max-w-7xl items-center px-5 py-20 sm:px-8 lg:px-10">
                <div className="max-w-3xl text-white">
                    <div className="mb-6 inline-flex rounded-full border border-white/30 bg-white/18 px-4 py-2 text-sm font-semibold tracking-wide backdrop-blur">
                        Family meal guide
                    </div>
                    <h1 className="text-4xl font-black leading-tight tracking-normal sm:text-6xl">
                        子どもと一緒の外食を、もっと気軽に。
                    </h1>
                    <p className="mt-6 max-w-2xl text-base leading-8 text-white/90 sm:text-lg">
                        ベビーカー、キッズメニュー、おむつ替えスペース、年齢目安。Fameal は、子育て家族が安心して選べる飲食店口コミサイトです。
                    </p>

                    <form action={routes.search} method="GET" className="mt-8 max-w-2xl rounded-lg bg-white p-2 shadow-2xl shadow-[#2d2318]/25 sm:flex">
                        <label className="sr-only" htmlFor="hero-keyword">スポット検索</label>
                        <input
                            id="hero-keyword"
                            name="keyword"
                            type="search"
                            placeholder="駅名・エリア・設備を複数ワードで探す"
                            className="min-h-14 flex-1 rounded-lg border-0 px-5 text-[#3f342b] placeholder:text-[#9a8a78] focus:ring-0"
                        />
                        <button className="mt-2 min-h-14 w-full rounded-lg bg-[#4a3c31] px-7 font-bold text-white transition hover:bg-[#6b573d] sm:mt-0 sm:w-auto">
                            Search
                        </button>
                    </form>

                    <div className="mt-7 flex flex-wrap gap-3">
                        <a href={routes.all} className="rounded-full bg-white px-5 py-3 text-sm font-bold text-[#4a3c31] transition hover:-translate-y-0.5 hover:bg-[#f7ebd6]">
                            All spots
                        </a>
                        <a href={routes.popular} className="rounded-full border border-white/40 px-5 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-white/15">
                            Popular
                        </a>
                        <a href={routes.create} className="rounded-full border border-white/40 px-5 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-white/15">
                            Share a spot
                        </a>
                    </div>
                </div>
            </div>
        </section>
    );
}

function QuickLinks({ links }: { links: QuickLink[] }) {
    return (
        <section className="mx-auto -mt-16 grid max-w-7xl gap-4 px-5 sm:px-8 lg:grid-cols-4 lg:px-10">
            {links.map((link) => (
                <a
                    href={link.href}
                    key={link.label}
                    className="group rounded-lg border border-white/70 bg-white/88 p-5 shadow-xl shadow-[#4a3c31]/10 backdrop-blur transition hover:-translate-y-1 hover:bg-white"
                >
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <p className="text-xs font-bold uppercase tracking-[0.18em] text-[#a36f45]">Explore</p>
                            <h2 className="mt-2 text-lg font-black text-[#3f342b]">{link.label}</h2>
                        </div>
                        <span className="grid h-10 w-10 place-items-center rounded-full bg-[#f7ebd6] text-[#4a3c31] transition group-hover:bg-[#4a3c31] group-hover:text-white">
                            <i className="fas fa-arrow-right text-sm" />
                        </span>
                    </div>
                    <p className="mt-4 text-sm leading-6 text-[#756758]">{link.note}</p>
                </a>
            ))}
        </section>
    );
}

function SpotCard({ spot }: { spot: Spot }) {
    const meta = useMemo(() => {
        const chunks = [spot.availableTimes.join('・'), spot.genre, spot.menuItems.join('・')].filter(Boolean);
        return chunks.join(' / ');
    }, [spot.availableTimes, spot.genre, spot.menuItems]);

    return (
        <a href={spot.detailUrl} className="group flex h-full min-h-[420px] flex-col overflow-hidden rounded-lg border border-[#eee1cf] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl hover:shadow-[#4a3c31]/10">
            <div className="relative aspect-[4/3] overflow-hidden bg-[#eadfc8]">
                {spot.imageUrl ? (
                    <img src={spot.imageUrl} alt={spot.name} className="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                ) : (
                    <div className="grid h-full place-items-center text-sm font-bold text-[#8d7b68]">No Image</div>
                )}
                <div className="absolute left-4 top-4 rounded-full border border-white/80 bg-white/95 px-3 py-1 text-xs font-black text-[#4a3c31] shadow-md shadow-[#3f342b]/15 backdrop-blur-sm">
                    <i className="fas fa-star mr-1 text-[#e6a93f]" /> {ratingText(spot.rating)}
                    <span className="ml-1 font-bold text-[#8d7b68]">({spot.reviewCount})</span>
                </div>
            </div>
            <div className="flex flex-1 flex-col p-5">
                <div className="flex items-start justify-between gap-3">
                    <h3 className="min-h-[3.5rem] text-xl font-black leading-snug text-[#3f342b]">{spot.name}</h3>
                    <span className="shrink-0 rounded-full bg-[#f7ebd6] px-3 py-1 text-xs font-bold text-[#7a5a3b]">
                        {spot.favoritesCount} likes
                    </span>
                </div>
                <p className="mt-3 truncate text-sm text-[#756758]">{spot.address}</p>
                <p className="mt-2 truncate text-sm font-semibold text-[#5f5144]">{meta || '時間・ジャンル未設定'}</p>
                <div className="mt-auto flex flex-wrap gap-2 pt-4">
                    {spot.tags.slice(0, 4).map((tag) => (
                        <span key={tag} className="rounded-full bg-[#fbf4ea] px-3 py-1 text-xs font-bold text-[#6d5948]">
                            {tag}
                        </span>
                    ))}
                </div>
            </div>
        </a>
    );
}

function FeaturedSpots({ spots, allUrl }: { spots: Spot[]; allUrl: string }) {
    return (
        <section className="mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:px-10">
            <div className="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p className="text-sm font-black uppercase tracking-[0.22em] text-[#a36f45]">Featured spots</p>
                    <h2 className="mt-3 text-3xl font-black tracking-normal text-[#3f342b] sm:text-4xl">最近のおすすめ</h2>
                </div>
                <a href={allUrl} className="inline-flex items-center gap-2 text-sm font-black text-[#4a3c31] hover:text-[#a36f45]">
                    すべて見る <i className="fas fa-arrow-right" />
                </a>
            </div>

            {spots.length > 0 ? (
                <div className="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                    {spots.slice(0, 8).map((spot) => <SpotCard key={spot.id} spot={spot} />)}
                </div>
            ) : (
                <div className="rounded-lg border border-dashed border-[#d8c7b4] bg-white/70 p-10 text-center text-[#756758]">
                    スポットはまだ登録されていません。
                </div>
            )}
        </section>
    );
}

function HomePage(props: HomePageProps) {
    return (
        <div className="bg-[#fbf5ec]">
            <Hero heroImages={props.heroImages} routes={props.routes} />
            <QuickLinks links={props.quickLinks} />
            <FeaturedSpots spots={props.spots} allUrl={props.routes.all} />
        </div>
    );
}

export function mountHomePage() {
    const root = document.getElementById('fameal-home-root');
    if (!root) return;

    const props = JSON.parse(root.dataset.props || '{}') as HomePageProps;
    createRoot(root).render(<HomePage {...props} />);
}

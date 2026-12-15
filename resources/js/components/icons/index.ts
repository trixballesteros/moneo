import { h, type Component } from 'vue';
import NaiveIcon, { type NaiveIconName } from './NaiveIcon.vue';

export type IconComponent = Component;

const makeIcon = (name: NaiveIconName): IconComponent => ({
    inheritAttrs: false,
    setup(_, { attrs }) {
        return () => h(NaiveIcon as Component, { ...attrs, name });
    },
});

export const AlertCircle = makeIcon('alert-circle');
export const AlertTriangle = makeIcon('alert-triangle');
export const ArrowDown = makeIcon('arrow-down');
export const ArrowLeft = makeIcon('arrow-left');
export const ArrowRight = makeIcon('arrow-right');
export const ArrowUp = makeIcon('arrow-up');
export const Book = makeIcon('book');
export const BookOpen = makeIcon('book');
export const Calendar = makeIcon('calendar');
export const Check = makeIcon('check');
export const CheckCircle = makeIcon('check-circle');
export const ChevronDown = makeIcon('chevron-down');
export const ChevronLeft = makeIcon('chevron-left');
export const ChevronRight = makeIcon('chevron-right');
export const ChevronUp = makeIcon('chevron-up');
export const ChevronsUpDown = makeIcon('chevrons-up-down');
export const Circle = makeIcon('circle');
export const Close = makeIcon('close');
export const Copy = makeIcon('copy');
export const CreditCard = makeIcon('credit-card');
export const Edit = makeIcon('edit');
export const Ellipsis = makeIcon('ellipsis');
export const Eye = makeIcon('eye');
export const EyeOff = makeIcon('eye-off');
export const Folder = makeIcon('folder');
export const FolderGit2 = makeIcon('folder');
export const Grid = makeIcon('grid');
export const Home = makeIcon('home');
export const KeyRound = makeIcon('key');
export const LayoutGrid = makeIcon('grid');
export const Loader2Icon = makeIcon('spinner');
export const LockKeyhole = makeIcon('lock');
export const LogOut = makeIcon('log-out');
export const Menu = makeIcon('menu');
export const Monitor = makeIcon('monitor');
export const Minus = makeIcon('minus');
export const MinusIcon = makeIcon('minus');
export const Moon = makeIcon('moon');
export const MoreHorizontal = makeIcon('ellipsis');
export const MoreHorizontalIcon = makeIcon('ellipsis');
export const MoreVertical = makeIcon('more-vertical');
export const PanelLeftClose = makeIcon('panel-left-close');
export const PanelLeftOpen = makeIcon('panel-left-open');
export const Plus = makeIcon('plus');
export const RefreshCw = makeIcon('refresh');
export const ScanLine = makeIcon('scan');
export const Search = makeIcon('search');
export const Settings = makeIcon('settings');
export const Shield = makeIcon('shield');
export const ShieldCheck = makeIcon('shield-check');
export const Sun = makeIcon('sun');
export const Trash2 = makeIcon('trash');
export const TriangleAlertIcon = makeIcon('alert-triangle');
export const X = makeIcon('close');
export const XIcon = makeIcon('close');
export const CircleCheckIcon = makeIcon('check-circle');
export const InfoIcon = makeIcon('info');
export const OctagonXIcon = makeIcon('x-circle');

export { NaiveIcon };

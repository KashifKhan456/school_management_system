<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import {
  LayoutDashboard,
  Users,
  CalendarDays,
  GraduationCap,
  CreditCard,
  Clock,
  Settings,
  LogOut,
  Menu,
  ChevronLeft,
} from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Separator } from '@/components/ui/separator';
import { ScrollArea } from '@/components/ui/scroll-area';
import { Sheet, SheetContent, SheetTrigger } from '@/components/ui/sheet';

defineProps({
  title: String,
});

const isSidebarCollapsed = ref(false);

const navigation = [
  { name: 'Dashboard', href: '/dashboard', icon: LayoutDashboard },
  { name: 'Students', href: '/students', icon: Users },
  { name: 'Attendance', href: '/attendance', icon: CalendarDays },
  { name: 'Exams', href: '/exams', icon: GraduationCap },
  { name: 'Fees', href: '/fees', icon: CreditCard },
  { name: 'Timetable', href: '/timetable', icon: Clock },
  { name: 'Settings', href: '/settings', icon: Settings },
];

const logout = () => {
  router.post(route('logout'));
};
</script>

<template>
  <div class="flex h-screen bg-background">
    <!-- Desktop Sidebar -->
    <aside
      :class="[
        'hidden md:flex flex-col border-r transition-all duration-300',
        isSidebarCollapsed ? 'w-16' : 'w-64',
      ]"
    >
      <div class="flex h-16 items-center justify-between px-4 border-b">
        <Link href="/" class="flex items-center gap-2 font-semibold">
          <GraduationCap class="h-6 w-6 text-primary" />
          <span v-if="!isSidebarCollapsed" class="truncate">School MS</span>
        </Link>
        <Button
          variant="ghost"
          size="icon"
          class="hidden md:flex"
          @click="isSidebarCollapsed = !isSidebarCollapsed"
        >
          <ChevronLeft
            :class="['h-4 w-4 transition-transform', isSidebarCollapsed && 'rotate-180']"
          />
        </Button>
      </div>

      <ScrollArea class="flex-1 py-4">
        <nav class="grid gap-1 px-2">
          <Link
            v-for="item in navigation"
            :key="item.name"
            :href="item.href"
            :class="[
              'flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors hover:bg-accent hover:text-accent-foreground',
              $page.url.startsWith(item.href) ? 'bg-accent text-accent-foreground' : 'text-muted-foreground',
            ]"
          >
            <component :is="item.icon" class="h-4 w-4 shrink-0" />
            <span v-if="!isSidebarCollapsed" class="truncate">{{ item.name }}</span>
          </Link>
        </nav>
      </ScrollArea>

      <div class="p-4 border-t">
        <DropdownMenu v-if="!isSidebarCollapsed">
          <DropdownMenuTrigger as-child>
            <Button variant="ghost" class="w-full justify-start gap-2 px-2">
              <Avatar class="h-8 w-8">
                <AvatarFallback>{{ $page.props.auth.user.name.charAt(0) }}</AvatarFallback>
              </Avatar>
              <div class="flex flex-col items-start text-left text-sm truncate">
                <span class="font-medium truncate">{{ $page.props.auth.user.name }}</span>
                <span class="text-xs text-muted-foreground truncate">{{ $page.props.auth.user.email }}</span>
              </div>
            </Button>
          </DropdownMenuTrigger>
          <DropdownMenuContent align="end" class="w-56">
            <DropdownMenuLabel>My Account</DropdownMenuLabel>
            <DropdownMenuSeparator />
            <DropdownMenuItem as-child>
                <Link :href="route('profile.edit')">Profile Settings</Link>
            </DropdownMenuItem>
            <DropdownMenuSeparator />
            <DropdownMenuItem class="text-destructive" @click="logout">
              <LogOut class="mr-2 h-4 w-4" />
              <span>Log out</span>
            </DropdownMenuItem>
          </DropdownMenuContent>
        </DropdownMenu>
        <Button v-else variant="ghost" size="icon" @click="logout" class="w-full">
            <LogOut class="h-4 w-4" />
        </Button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex flex-col flex-1 overflow-hidden">
      <!-- Navbar -->
      <header class="flex h-16 items-center border-b px-4 gap-4 bg-background">
        <Sheet>
          <SheetTrigger as-child>
            <Button variant="ghost" size="icon" class="md:hidden">
              <Menu class="h-5 w-5" />
            </Button>
          </SheetTrigger>
          <SheetContent side="left" class="w-64 p-0">
             <div class="flex h-16 items-center px-4 border-b">
                <Link href="/" class="flex items-center gap-2 font-semibold">
                    <GraduationCap class="h-6 w-6 text-primary" />
                    <span>School MS</span>
                </Link>
            </div>
            <ScrollArea class="flex-1 py-4">
                <nav class="grid gap-1 px-2">
                    <Link
                        v-for="item in navigation"
                        :key="item.name"
                        :href="item.href"
                        :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition-colors hover:bg-accent hover:text-accent-foreground',
                        $page.url.startsWith(item.href) ? 'bg-accent text-accent-foreground' : 'text-muted-foreground',
                        ]"
                    >
                        <component :is="item.icon" class="h-4 w-4" />
                        <span>{{ item.name }}</span>
                    </Link>
                </nav>
            </ScrollArea>
          </SheetContent>
        </Sheet>

        <div class="flex-1 font-semibold text-lg truncate">
          {{ title }}
        </div>

        <div class="flex items-center gap-4">
             <!-- Top navbar right icons can go here -->
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 overflow-y-auto p-4 md:p-6 bg-muted/20">
        <slot />
      </main>
    </div>
  </div>
</template>

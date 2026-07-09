import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'core/providers/auth_notifier.dart';
import 'core/theme/app_theme.dart';
import 'features/auth/login_screen.dart';
import 'features/auth/register_screen.dart';
import 'features/profile/profile_screen.dart';
import 'features/todos/todo_list_screen.dart';
import 'features/todos/todo_detail_screen.dart';

void main() {
  runApp(const ProviderScope(child: SiTodoListMahasiswaApp()));
}

class SiTodoListMahasiswaApp extends ConsumerWidget {
  const SiTodoListMahasiswaApp({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final authToken = ref.watch(authNotifierProvider);

    final router = GoRouter(
      initialLocation: authToken == null ? '/login' : '/home',
      routes: [
        GoRoute(
          path: '/login',
          builder: (context, state) => const LoginScreen(),
        ),
        GoRoute(
          path: '/register',
          builder: (context, state) => const RegisterScreen(),
        ),
        GoRoute(
          path: '/home',
          builder: (context, state) => const TodoListScreen(),
        ),
        GoRoute(
          path: '/profile',
          builder: (context, state) => const ProfileScreen(),
        ),
        GoRoute(
          path: '/todos/:id',
          builder: (context, state) {
            final id = state.pathParameters['id'] ?? '';
            return TodoDetailScreen(todoId: id);
          },
        ),
      ],
      redirect: (context, state) {
        final location = state.location;
        final loggingIn = location == '/login' || location == '/register';
        if (authToken == null && !loggingIn) return '/login';
        if (authToken != null && loggingIn) return '/home';
        return null;
      },
    );

    return MaterialApp.router(
      title: 'SI ToDoList Mahasiswa',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.darkTheme,
      routerConfig: router,
    );
  }
}

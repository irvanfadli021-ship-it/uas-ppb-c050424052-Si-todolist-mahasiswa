import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../features/auth/auth_service.dart';

class RegisterScreen extends ConsumerStatefulWidget {
  const RegisterScreen({Key? key}) : super(key: key);

  @override
  ConsumerState<RegisterScreen> createState() => _RegisterScreenState();
}

class _RegisterScreenState extends ConsumerState<RegisterScreen> {
  final _campusController = TextEditingController();
  final _nameController = TextEditingController();
  final _nimController = TextEditingController();
  final _emailController = TextEditingController();
  final _phoneController = TextEditingController();
  final _passwordController = TextEditingController();
  final _passwordConfirmationController = TextEditingController();
  bool _loading = false;

  @override
  void dispose() {
    _campusController.dispose();
    _nameController.dispose();
    _nimController.dispose();
    _emailController.dispose();
    _phoneController.dispose();
    _passwordController.dispose();
    _passwordConfirmationController.dispose();
    super.dispose();
  }

  void _submit() {
    final campus = _campusController.text.trim();
    final name = _nameController.text.trim();
    final nim = _nimController.text.trim();
    final email = _emailController.text.trim();
    final phone = _phoneController.text.trim();
    final password = _passwordController.text.trim();
    final passwordConfirmation = _passwordConfirmationController.text.trim();

    if (campus.isEmpty ||
        name.isEmpty ||
        nim.isEmpty ||
        email.isEmpty ||
        phone.isEmpty ||
        password.isEmpty ||
        passwordConfirmation.isEmpty) {
      ScaffoldMessenger.of(context)
          .showSnackBar(const SnackBar(content: Text('Lengkapi semua field')));
      return;
    }

    if (password != passwordConfirmation) {
      ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Password confirmation tidak sama')));
      return;
    }

    setState(() => _loading = true);
    final svc = AuthService();
    svc.register({
      'name': name,
      'nim': nim,
      'email': email,
      'no_hp': phone,
      'kampus': campus,
      'password': password,
      'password_confirmation': passwordConfirmation,
    }).then((_) {
      ScaffoldMessenger.of(context)
          .showSnackBar(const SnackBar(content: Text('Registrasi berhasil')));
      context.go('/login');
    }).catchError((e) {
      ScaffoldMessenger.of(context)
          .showSnackBar(SnackBar(content: Text(e.toString())));
    }).whenComplete(() {
      if (mounted) setState(() => _loading = false);
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Register')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            const SizedBox(height: 24),
            TextField(
                controller: _campusController,
                decoration: const InputDecoration(labelText: 'Kampus')),
            const SizedBox(height: 12),
            TextField(
                controller: _nameController,
                decoration: const InputDecoration(labelText: 'Nama Lengkap')),
            const SizedBox(height: 12),
            TextField(
                controller: _nimController,
                decoration: const InputDecoration(labelText: 'NIM')),
            const SizedBox(height: 12),
            TextField(
                controller: _emailController,
                decoration: const InputDecoration(labelText: 'Email')),
            const SizedBox(height: 12),
            TextField(
                controller: _phoneController,
                decoration: const InputDecoration(labelText: 'No. HP')),
            const SizedBox(height: 12),
            TextField(
                controller: _passwordController,
                decoration: const InputDecoration(labelText: 'Password'),
                obscureText: true),
            const SizedBox(height: 12),
            TextField(
                controller: _passwordConfirmationController,
                decoration:
                    const InputDecoration(labelText: 'Konfirmasi Password'),
                obscureText: true),
            const SizedBox(height: 24),
            ElevatedButton(
                onPressed: _loading ? null : _submit,
                child: _loading
                    ? const CircularProgressIndicator()
                    : const Text('Daftar')),
            const SizedBox(height: 12),
            TextButton(
                onPressed: () => context.go('/login'),
                child: const Text('Sudah punya akun? Masuk')),
          ],
        ),
      ),
    );
  }
}

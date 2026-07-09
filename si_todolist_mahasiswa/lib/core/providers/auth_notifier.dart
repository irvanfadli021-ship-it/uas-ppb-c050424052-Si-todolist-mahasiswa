import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

final _storage = const FlutterSecureStorage();

class AuthNotifier extends StateNotifier<String?> {
  AuthNotifier() : super(null) {
    _load();
  }

  Future<void> _load() async {
    final token = await _storage.read(key: 'auth_token');
    state = token;
  }

  Future<void> setToken(String token) async {
    await _storage.write(key: 'auth_token', value: token);
    state = token;
  }

  Future<void> clear() async {
    await _storage.delete(key: 'auth_token');
    state = null;
  }
}

final authNotifierProvider = StateNotifierProvider<AuthNotifier, String?>((ref) => AuthNotifier());

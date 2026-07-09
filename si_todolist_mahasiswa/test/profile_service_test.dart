import 'package:flutter_test/flutter_test.dart';
import 'package:si_todolist_mahasiswa/features/profile/profile_service.dart';

void main() {
  group('ProfileService', () {
    test('extracts the nested user payload from a wrapped profile response', () {
      final service = ProfileService();
      final payload = {
        'user': {
          'id': 7,
          'name': 'Budi',
          'email': 'budi@example.com',
          'role': 'mahasiswa',
        },
      };

      final user = service.extractUser(payload);

      expect(user['id'], 7);
      expect(user['name'], 'Budi');
      expect(user['email'], 'budi@example.com');
    });

    test('returns the payload directly when the response already contains a user map', () {
      final service = ProfileService();
      final payload = {
        'id': 8,
        'name': 'Sari',
        'email': 'sari@example.com',
      };

      final user = service.extractUser(payload);

      expect(user['name'], 'Sari');
      expect(user['email'], 'sari@example.com');
    });
  });
}

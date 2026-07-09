import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../core/providers/auth_notifier.dart';
import 'todo_notifier.dart';

class TodoListScreen extends ConsumerWidget {
  const TodoListScreen({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final todos = ref.watch(todosProvider);
    return Scaffold(
      appBar: AppBar(
        title: const Text('Todos'),
        actions: [
          IconButton(
            icon: const Icon(Icons.person),
            onPressed: () => context.go('/profile'),
          ),
          IconButton(
            icon: const Icon(Icons.logout),
            onPressed: () async {
              await ref.read(authNotifierProvider.notifier).clear();
              context.go('/login');
            },
          ),
        ],
      ),
      body: todos.when(
        data: (list) {
          if (list.isEmpty) return const Center(child: Text('Belum ada todo'));
          return ListView.separated(
            padding: const EdgeInsets.all(16.0),
            itemBuilder: (context, index) {
              final todo = list[index] as Map<String, dynamic>;
              return Card(
                color: Theme.of(context).colorScheme.surface,
                child: ListTile(
                  title: Text(todo['judul'] ?? todo['title'] ?? 'Untitled'),
                  subtitle: Text(todo['deskripsi'] ?? ''),
                  trailing: const Icon(Icons.arrow_forward_ios, size: 18),
                  onTap: () => context.go('/todos/${todo['id']}'),
                ),
              );
            },
            separatorBuilder: (context, index) => const SizedBox(height: 12),
            itemCount: list.length,
          );
        },
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (e, st) => Center(child: Text('Error: $e')),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          try {
            final categories =
                await ref.read(todoServiceProvider).fetchCategories();
            if (!context.mounted) return;

            await showDialog<void>(
              context: context,
              builder: (ctx) {
                final titleController = TextEditingController();
                final descriptionController = TextEditingController();
                final deadlineController = TextEditingController();
                String? selectedCategoryId = categories.isNotEmpty
                    ? categories.first['id']?.toString()
                    : null;
                String selectedPriority = 'sedang';

                return StatefulBuilder(
                  builder: (context, setState) {
                    return AlertDialog(
                      backgroundColor: Theme.of(context).colorScheme.surface,
                      title: const Text('Buat Todo'),
                      content: SingleChildScrollView(
                        child: Column(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            TextField(
                              controller: titleController,
                              decoration:
                                  const InputDecoration(labelText: 'Judul'),
                            ),
                            const SizedBox(height: 12),
                            TextField(
                              controller: descriptionController,
                              decoration: const InputDecoration(
                                  labelText: 'Deskripsi (opsional)'),
                              maxLines: 2,
                            ),
                            const SizedBox(height: 12),
                            DropdownButtonFormField<String>(
                              value: selectedCategoryId,
                              decoration:
                                  const InputDecoration(labelText: 'Kategori'),
                              items: categories
                                  .map(
                                    (category) => DropdownMenuItem<String>(
                                      value: category['id']?.toString(),
                                      child: Text((category['nama_kategori'] ??
                                              'Kategori')
                                          .toString()),
                                    ),
                                  )
                                  .toList(),
                              onChanged: (value) =>
                                  setState(() => selectedCategoryId = value),
                            ),
                            const SizedBox(height: 12),
                            DropdownButtonFormField<String>(
                              value: selectedPriority,
                              decoration:
                                  const InputDecoration(labelText: 'Prioritas'),
                              items: const [
                                DropdownMenuItem(
                                    value: 'rendah', child: Text('Rendah')),
                                DropdownMenuItem(
                                    value: 'sedang', child: Text('Sedang')),
                                DropdownMenuItem(
                                    value: 'tinggi', child: Text('Tinggi')),
                              ],
                              onChanged: (value) {
                                if (value != null) {
                                  setState(() => selectedPriority = value);
                                }
                              },
                            ),
                            const SizedBox(height: 12),
                            TextField(
                              controller: deadlineController,
                              decoration: const InputDecoration(
                                  labelText: 'Deadline (YYYY-MM-DD, opsional)'),
                            ),
                          ],
                        ),
                      ),
                      actions: [
                        TextButton(
                          onPressed: () => Navigator.of(ctx).pop(),
                          child: const Text('Batal'),
                        ),
                        ElevatedButton(
                          onPressed: () async {
                            final judul = titleController.text.trim();
                            final deskripsi = descriptionController.text.trim();
                            final deadline = deadlineController.text.trim();

                            if (judul.isEmpty || selectedCategoryId == null) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(
                                    content:
                                        Text('Judul dan kategori wajib diisi')),
                              );
                              return;
                            }

                            try {
                              await ref.read(todoServiceProvider).createTodo({
                                'judul': judul,
                                'deskripsi':
                                    deskripsi.isEmpty ? null : deskripsi,
                                'kategori_id': int.parse(selectedCategoryId!),
                                'prioritas': selectedPriority,
                                'deadline': deadline.isEmpty ? null : deadline,
                              });
                              if (ctx.mounted) Navigator.of(ctx).pop();
                              await ref.read(todosProvider.notifier).fetch();
                            } catch (e) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                SnackBar(content: Text(e.toString())),
                              );
                            }
                          },
                          child: const Text('Buat'),
                        ),
                      ],
                    );
                  },
                );
              },
            );
          } catch (e) {
            ScaffoldMessenger.of(context)
                .showSnackBar(SnackBar(content: Text(e.toString())));
          }
        },
        backgroundColor: Theme.of(context).colorScheme.primary,
        child: const Icon(Icons.add),
      ),
    );
  }
}

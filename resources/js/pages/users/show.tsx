import { Link } from '@inertiajs/react';

import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { home } from '@/wayfinder/routes';
import type { App } from '@/wayfinder/types';

interface User {
    id: number;
    name: string;
    email: string;
    role: App.Enums.Role;
    emailVerifiedAt: string | null;
    createdAt: string;
    updatedAt: string;
}

interface Props {
    user: User;
}

export default function Show({ user }: Props) {
    return (
        <div className="flex min-h-screen items-center justify-center bg-zinc-50 p-4">
            <Card className="w-full max-w-md">
                <CardHeader>
                    <CardTitle>{user.name}</CardTitle>
                    <CardDescription>User details</CardDescription>
                </CardHeader>
                <CardContent className="space-y-4">
                    <div>
                        <dt className="text-muted-foreground text-sm font-medium">Email</dt>
                        <dd className="mt-1">{user.email}</dd>
                    </div>
                    <div>
                        <dt className="text-muted-foreground text-sm font-medium">Role</dt>
                        <dd className="mt-1 capitalize">{user.role}</dd>
                    </div>
                    <div>
                        <dt className="text-muted-foreground text-sm font-medium">Member since</dt>
                        <dd className="mt-1">
                            {new Date(user.createdAt).toLocaleDateString()}
                        </dd>
                    </div>
                    {user.emailVerifiedAt && (
                        <div>
                            <dt className="text-muted-foreground text-sm font-medium">Email verified</dt>
                            <dd className="mt-1">
                                {new Date(user.emailVerifiedAt).toLocaleDateString()}
                            </dd>
                        </div>
                    )}
                </CardContent>
                <CardFooter>
                    <Button asChild className="w-full">
                        <Link href={home.url()}>Create Another User</Link>
                    </Button>
                </CardFooter>
            </Card>
        </div>
    );
}
